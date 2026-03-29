<?php

namespace App\Services\Payment;

/**
 * Value object returned after processing a payment webhook.
 */
final class PaymentWebhookResult
{
    public function __construct(
        public readonly bool    $success,
        public readonly string  $bookingCode,
        public readonly string  $transactionStatus, // 'paid' | 'failed' | 'expired' | 'pending'
        public readonly string  $gatewayTransactionId,
        public readonly ?int    $amount,
        public readonly ?string $paymentMethod,
        public readonly ?string $paidAt,
        public readonly array   $rawPayload,
        public readonly ?string $errorMessage = null,
    ) {}
}
