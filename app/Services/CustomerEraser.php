<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\FinanceEntry;
use App\Models\PaymentCorrection;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\DB;

/**
 * Müşteri silme. Finans kaydı olmayan müşteri talepleriyle birlikte silinir;
 * finans kaydı olan müşterinin kişisel verileri silinir (anonimleştirilir), tutarlar korunur.
 */
class CustomerEraser
{
    public const DELETED = 'deleted';

    public const ANONYMIZED = 'anonymized';

    public const PLACEHOLDER = 'Silinmiş müşteri';

    public function erase(Customer $customer): string
    {
        return DB::transaction(function () use ($customer) {
            $customer = Customer::query()->lockForUpdate()->findOrFail($customer->id);
            $requestIds = ServiceRequest::query()->where('customer_id', $customer->id)->pluck('id');
            $hasLedger = FinanceEntry::query()->whereIn('service_request_id', $requestIds)->exists()
                || PaymentCorrection::query()->whereIn('service_request_id', $requestIds)->exists();

            if (! $hasLedger) {
                ServiceRequest::query()->whereIn('id', $requestIds)->delete();
                $customer->delete();

                return self::DELETED;
            }

            ServiceRequest::query()->whereIn('id', $requestIds)->update([
                'name' => self::PLACEHOLDER, 'phone' => '', 'address' => '', 'description' => null,
                'latitude' => null, 'longitude' => null, 'admin_notes' => null, 'fingerprint' => null,
            ]);
            $customer->update(['name' => self::PLACEHOLDER, 'phone' => 'silindi-'.$customer->id, 'address' => '']);

            return self::ANONYMIZED;
        });
    }
}
