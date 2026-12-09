<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\ServiceStatus;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceRequest extends Model
{
    protected $fillable = [
        'number', 'submission_key', 'fingerprint', 'customer_id', 'service_id',
        'service_title', 'name', 'phone', 'district', 'address', 'description',
        'latitude', 'longitude', 'privacy_acknowledged_at', 'source', 'status',
        'cancel_reason', 'admin_notes', 'amount_minor', 'payment_method', 'paid_at', 'payment_revision',
    ];

    protected function casts(): array
    {
        return [
            'status' => ServiceStatus::class,
            'payment_method' => PaymentMethod::class,
            'amount_minor' => 'integer',
            'payment_revision' => 'integer',
            'paid_at' => 'datetime',
            'privacy_acknowledged_at' => 'datetime',
            'latitude' => 'decimal:6',
            'longitude' => 'decimal:6',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ServiceRequestEvent::class);
    }

    public function paymentCorrections(): HasMany
    {
        return $this->hasMany(PaymentCorrection::class);
    }

    #[Scope]
    protected function pendingCollection(Builder $query): void
    {
        $query->where('status', ServiceStatus::Completed)->whereNull('paid_at')
            ->where(fn (Builder $amounts) => $amounts->whereNull('amount_minor')->orWhere('amount_minor', '>', 0));
    }

    public function destination(): string
    {
        return $this->latitude !== null && $this->longitude !== null
            ? $this->latitude.','.$this->longitude
            : $this->address.', '.$this->district;
    }
}
