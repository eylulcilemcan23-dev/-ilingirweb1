<?php

namespace App\Services;

use App\Enums\FinanceKind;
use App\Enums\PaymentMethod;
use App\Models\FinanceEntry;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Support\Lira;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FinanceLedger
{
    public function saveManual(User $actor, FinanceKind $kind, array $input, ?FinanceEntry $entry = null): FinanceEntry
    {
        abort_unless($actor->is_admin, 403);

        $data = Validator::make($input, [
            'submission_key' => ['nullable', 'uuid'],
            'occurred_on' => ['required', 'date_format:Y-m-d'],
            'description' => ['required', 'string', 'max:500'],
            'amount' => ['required', Lira::AMOUNT_RULE],
            'category' => ['required', Rule::in(array_keys($kind->categories()))],
            'payment_method' => [$kind === FinanceKind::Income ? 'required' : 'nullable', Rule::enum(PaymentMethod::class)],
        ])->validate();

        $amount = Lira::minor((string) $data['amount']);
        if ($amount <= 0) {
            throw ValidationException::withMessages(['amount' => 'Tutar sıfırdan büyük olmalıdır.']);
        }

        return DB::transaction(function () use ($entry, $data, $kind, $amount) {
            $current = $entry ? FinanceEntry::lockForUpdate()->findOrFail($entry->id) : null;
            if ($current && ($current->service_request_id !== null || $current->kind !== $kind)) {
                throw ValidationException::withMessages(['amount' => 'Bu kayıt servis tahsilatından yönetilir.']);
            }

            $values = [
                'kind' => $kind,
                'category' => $data['category'],
                'payment_method' => $data['payment_method'] ?? null,
                'occurred_on' => $data['occurred_on'],
                'amount_minor' => $amount,
                'description' => $data['description'],
            ];

            if ($current) {
                $current->update($values);

                return $current;
            }

            $key = $data['submission_key'] ?? null;

            return $key
                ? FinanceEntry::query()->createOrFirst(['submission_key' => $key], $values)
                : FinanceEntry::create($values);
        }, attempts: 3);
    }

    // ServiceWorkflow holds the service row lock and owns the transaction.
    public function reconcileService(ServiceRequest $record): void
    {
        if (! $record->paid_at) {
            if ($entry = FinanceEntry::where('service_request_id', $record->id)->booked()->first()) {
                $entry->update(['voided_at' => now()]);
            }

            return;
        }

        FinanceEntry::updateOrCreate(['service_request_id' => $record->id], [
            'kind' => FinanceKind::Income,
            'category' => 'service',
            'payment_method' => $record->payment_method,
            'amount_minor' => $record->amount_minor,
            'occurred_on' => $record->paid_at->toDateString(),
            'description' => 'Servis tahsilatı',
            'voided_at' => null,
        ]);
    }
}
