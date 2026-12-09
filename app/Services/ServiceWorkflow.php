<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Enums\ServiceStatus;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ServiceWorkflow
{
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
        $data = Validator::make($data, [
            'amount' => ['required', 'regex:/^(?:[1-9][0-9]{0,6}|0)(?:[.,][0-9]{1,2})?$/D'],
            'paid' => ['required', 'boolean'],
            'payment_method' => ['nullable', 'required_if:paid,true,1', Rule::enum(PaymentMethod::class)],
        ])->validate();
        [$whole, $fraction] = array_pad(preg_split('/[.,]/', (string) $data['amount']), 2, '0');
        $minor = (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
        if ($data['paid'] && ($minor === 0 || empty($data['payment_method']))) {
            throw ValidationException::withMessages(['amount' => 'Tahsilat için sıfırdan büyük ücret ve ödeme yöntemi gerekir.']);
        }

        DB::transaction(function () use ($record, $data, $minor) {
            $current = ServiceRequest::lockForUpdate()->findOrFail($record->id);
            if ($current->status !== ServiceStatus::Completed || $current->paid_at) {
                throw ValidationException::withMessages(['amount' => 'Yalnızca tamamlanmış ve tahsil edilmemiş servis için kayıt yapılabilir.']);
            }
            $current->update([
                'amount_minor' => $minor,
                'payment_method' => $data['payment_method'] ?? null,
                'paid_at' => $data['paid'] ? now() : null,
            ]);
        }, attempts: 3);
    }
}
