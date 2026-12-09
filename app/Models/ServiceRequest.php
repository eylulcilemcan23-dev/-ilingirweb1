<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\ServiceStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceRequest extends Model
{
    protected $fillable = [
        'number', 'submission_key', 'fingerprint', 'customer_id', 'service_id',
        'service_title', 'name', 'phone', 'district', 'address', 'description',
        'latitude', 'longitude', 'privacy_acknowledged_at', 'source', 'status',
        'cancel_reason', 'admin_notes', 'amount_minor', 'payment_method', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ServiceStatus::class,
            'payment_method' => PaymentMethod::class,
            'amount_minor' => 'integer',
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

    public function destination(): string
    {
        return $this->latitude !== null && $this->longitude !== null
            ? $this->latitude.','.$this->longitude
            : $this->address.', '.$this->district;
    }
}
