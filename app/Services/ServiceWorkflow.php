<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Enums\ServiceStatus;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Support\Lira;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ServiceWorkflow
{
    public function __construct(private FinanceLedger $ledger) {}

    public function changeStatus(ServiceRequest $record, User $actor, ServiceStatus $next, ?string $reason = null): void
    {
        abort_unless($actor->is_admin, 403);
        DB::transaction(function () use ($record, $actor, $next, $reason) {
            $current = ServiceRequest::lockForUpdate()->findOrFail($record->id);
            if (! in_array($next, $current->status->next(), true)) {
                throw ValidationException::withMessages(['status' => 'Talebin güncel durumu bu işleme izin vermiyor.']);
            }
            if ($next === ServiceStatus::Cancelled) {
                Validator::make(['cancel_reason' => $reason], ['cancel_reason' => ['required', 'string', 'max:1000']])->validate();
            }

            $current->update(['status' => $next, 'cancel_reason' => $next === ServiceStatus::Cancelled ? $reason : null]);
            $current->events()->create(['status' => $next, 'user_id' => $actor->id]);
        }, attempts: 3);
    }

    public function savePayment(ServiceRequest $record, User $actor, array $data): void
    {
        abort_unless($actor->is_admin, 403);
        [$data, $minor] = $this->validatedPayment($data);

        DB::transaction(function () use ($record, $data, $minor) {
            $current = ServiceRequest::lockForUpdate()->findOrFail($record->id);
            if ($current->status !== ServiceStatus::Completed || $current->paid_at) {
                throw ValidationException::withMessages(['amount' => 'Yalnızca tamamlanmış ve tahsil edilmemiş servis için kayıt yapılabilir.']);
            }

            $this->writePayment($current, $data, $minor, false);
        }, attempts: 3);
    }

    public function correctPayment(ServiceRequest $record, User $actor, array $data): void
    {
        abort_unless($actor->is_admin, 403);
        $details = Validator::make($data, [
            'reason' => ['required', 'string', 'max:500'],
            'revision' => ['required', 'integer', 'min:0'],
        ])->validate();
        [$data, $minor] = $this->validatedPayment($data);

        DB::transaction(function () use ($record, $actor, $data, $minor, $details) {
            $current = ServiceRequest::lockForUpdate()->findOrFail($record->id);
            if ($current->status !== ServiceStatus::Completed || ! $current->paid_at) {
                throw ValidationException::withMessages(['amount' => 'Yalnızca tahsil edilmiş servis düzeltilebilir.']);
            }
            if ($current->payment_revision !== (int) $details['revision']) {
                throw ValidationException::withMessages(['amount' => 'Tahsilat değişti. Güncel kaydı açıp yeniden deneyin.']);
            }

            $before = $this->snapshot($current);
            $this->writePayment($current, $data, $minor, true);
            $current->paymentCorrections()->create([
                'user_id' => $actor->id, 'before' => $before, 'after' => $this->snapshot($current), 'reason' => $details['reason'],
            ]);
        }, attempts: 3);
    }

    private function validatedPayment(array $input): array
    {
        $data = Validator::make($input, [
            'amount' => ['required', Lira::AMOUNT_RULE],
            'paid' => ['required', 'boolean'],
            'payment_method' => ['nullable', 'required_if:paid,true,1', Rule::enum(PaymentMethod::class)],
        ])->validate();

        $minor = Lira::minor((string) $data['amount']);
        if ($data['paid'] && ($minor === 0 || empty($data['payment_method']))) {
            throw ValidationException::withMessages(['amount' => 'Tahsilat için sıfırdan büyük ücret ve ödeme yöntemi gerekir.']);
        }

        return [$data, $minor];
    }

    private function writePayment(ServiceRequest $record, array $data, int $minor, bool $correction): void
    {
        $record->update([
            'amount_minor' => $minor,
            'payment_method' => $data['payment_method'] ?? null,
            'paid_at' => $data['paid'] ? ($correction ? $record->paid_at : now()) : null,
            'payment_revision' => $record->payment_revision + 1,
        ]);
        $this->ledger->reconcileService($record);
    }

    private function snapshot(ServiceRequest $record): array
    {
        return [
            'amount_minor' => $record->amount_minor,
            'payment_method' => $record->payment_method?->value,
            'paid_at' => $record->paid_at?->toDateTimeString(),
        ];
    }
}
