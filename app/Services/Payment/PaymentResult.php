<?php

namespace App\Services\Payment;

/**
 * Value object returned after creating a payment charge.
 * Normalises the response across Midtrans / DOKU / Xendit.
 */
final class PaymentResult
{
    public function __construct(
        public readonly bool    $success,
        public readonly string  $gateway,
        public readonly string  $gatewayTransactionId,
        public readonly string  $gatewayOrderId,
        public readonly int     $amount,
        public readonly string  $paymentMethod,     // bank_transfer | ewallet | qris | credit_card
        public readonly ?string $vaNumber,          // Virtual account number (if applicable)
        public readonly ?string $paymentCode,       // Convenience store code (if applicable)
        public readonly ?string $redirectUrl,       // For Snap / hosted payment pages
        public readonly ?string $snapToken,         // Midtrans Snap token
        public readonly ?string $qrString,          // QRIS string
        public readonly ?string $expiresAt,         // ISO-8601
        public readonly array   $rawResponse,
        public readonly ?string $errorMessage = null,
    ) {}

    public static function failed(string $gateway, string $message, array $raw = []): self
    {
        return new self(
            success:              false,
            gateway:              $gateway,
            gatewayTransactionId: '',
            gatewayOrderId:       '',
            amount:               0,
            paymentMethod:        '',
            vaNumber:             null,
            paymentCode:          null,
            redirectUrl:          null,
            snapToken:            null,
            qrString:             null,
            expiresAt:            null,
            rawResponse:          $raw,
            errorMessage:         $message,
        );
    }
}
