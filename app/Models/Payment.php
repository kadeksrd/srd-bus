<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Helpers\Rupiah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'gateway', 'payment_method',
        'gateway_transaction_id', 'gateway_order_id',
        'va_number', 'payment_code',
        'amount', 'currency', 'status',
        'gateway_response', 'webhook_payload',
        'paid_at', 'expires_at', 'failure_reason',
    ];

    protected $casts = [
        'amount'           => 'integer',
        'status'           => PaymentStatus::class,
        'gateway_response' => 'array',
        'webhook_payload'  => 'array',
        'paid_at'          => 'datetime',
        'expires_at'       => 'datetime',
    ];

    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }

    public function getFormattedAmountAttribute(): string
    {
        return Rupiah::format($this->amount);
    }

    public function isSuccessful(): bool
    {
        return $this->status === PaymentStatus::Success;
    }
}
