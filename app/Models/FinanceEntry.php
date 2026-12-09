<?php

namespace App\Models;

use App\Enums\FinanceKind;
use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceEntry extends Model
{
    protected $fillable = [
        'service_request_id', 'kind', 'category', 'payment_method', 'amount_minor',
        'occurred_on', 'description', 'voided_at', 'submission_key',
    ];

    protected function casts(): array
    {
        return [
            'kind' => FinanceKind::class,
            'payment_method' => PaymentMethod::class,
            'amount_minor' => 'integer',
            'occurred_on' => 'immutable_date',
            'voided_at' => 'datetime',
        ];
    }

    public function setOccurredOnAttribute(mixed $value): void
    {
        $this->attributes['occurred_on'] = $this->asDateTime($value)->toDateString();
    }

    #[Scope]
    protected function booked(Builder $query): void
    {
        $query->whereNull('voided_at');
    }

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function categoryLabel(): string
    {
        return $this->category === 'service' ? 'Servis tahsilatı' : ($this->kind->categories()[$this->category] ?? 'Diğer');
    }
}
