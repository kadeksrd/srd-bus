<?php

namespace App\Services\Payment;

use App\Models\Ticket;

interface PaymentGatewayInterface
{
    /**
     * Create a payment charge / transaction at the gateway.
     */
    public function createCharge(Ticket $ticket): PaymentResult;

    /**
     * Handle an incoming webhook payload from the gateway.
     */
    public function handleWebhook(array $payload): PaymentWebhookResult;

    /**
     * Verify the authenticity of an incoming webhook request.
     */
    public function verifyWebhookSignature(array $payload, array $headers): bool;

    /**
     * Return the gateway identifier string.
     */
    public function getGatewayName(): string;
}
