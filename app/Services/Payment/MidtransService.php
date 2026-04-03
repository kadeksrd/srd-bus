<?php

namespace App\Services\Payment;

use App\Models\Ticket;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Illuminate\Support\Facades\Log;

class MidtransService implements PaymentGatewayInterface
{
    public function __construct()
    {
        Config::$serverKey    = config('payment.midtrans.server_key');
        Config::$clientKey    = config('payment.midtrans.client_key');
        Config::$isProduction = config('payment.midtrans.is_production');
        Config::$isSanitized  = config('payment.midtrans.is_sanitized');
        Config::$is3ds        = config('payment.midtrans.is_3ds');
    }

    public function getGatewayName(): string
    {
        return 'midtrans';
    }

    public function createCharge(Ticket $ticket): PaymentResult
    {
        try {
            $ticket->load(['passengers', 'stop', 'schedule.route']);

            $params = [
                'transaction_details' => [
                    'order_id'     => $ticket->code,
                    'gross_amount' => $ticket->total_amount,
                ],
                'item_details' => $this->buildItemDetails($ticket),
                'customer_details' => [
                    'first_name' => $ticket->contact_name,
                    'email'      => $ticket->contact_email,
                    'phone'      => $ticket->contact_phone,
                ],
                'callbacks' => [
                    'finish'  => route('payment.success', ['ticket' => $ticket->code]),
                    'error'   => route('payment.failed',  ['ticket' => $ticket->code]),
                    'pending' => route('payment.show',    ['ticket' => $ticket->code]),
                ],
                'expiry' => [
                    'start_time' => now()->format('Y-m-d H:i:s O'),
                    'unit'       => 'minutes',
                    'duration'   => config('sipetik.ticket.expiry_minutes', 30),
                ],
                // Enabled payment channels for Indonesian users
                'enabled_payments' => [
                    'credit_card', 'bca_va', 'bni_va', 'bri_va', 'mandiri_bill',
                    'permata_va', 'other_va', 'gopay', 'shopeepay', 'indomaret',
                    'alfamart', 'qris',
                ],
            ];

            $snapToken = Snap::getSnapToken($params);
            $snapUrl   = config('payment.midtrans.snap_url') . $snapToken;

            return new PaymentResult(
                success:              true,
                gateway:              'midtrans',
                gatewayTransactionId: $snapToken,
                gatewayOrderId:       $ticket->code,
                amount:               $ticket->total_amount,
                paymentMethod:        'snap',
                vaNumber:             null,
                paymentCode:          null,
                redirectUrl:          $snapUrl,
                snapToken:            $snapToken,
                qrString:             null,
                expiresAt:            $ticket->expires_at->toIso8601String(),
                rawResponse:          ['snap_token' => $snapToken],
            );

        } catch (\Throwable $e) {
            Log::error('Midtrans createCharge failed', [
                'ticket' => $ticket->code,
                'error'   => $e->getMessage(),
            ]);
            return PaymentResult::failed('midtrans', $e->getMessage());
        }
    }

    public function handleWebhook(array $payload): PaymentWebhookResult
    {
        try {
            // Midtrans sends JSON notification
            $status         = $payload['transaction_status'] ?? '';
            $fraudStatus    = $payload['fraud_status']       ?? '';
            $orderId        = $payload['order_id']           ?? '';
            $transactionId  = $payload['transaction_id']     ?? '';
            $grossAmount    = (int) ($payload['gross_amount'] ?? 0);
            $paymentType    = $payload['payment_type']       ?? '';
            $settlementTime = $payload['settlement_time']    ?? null;

            // Map Midtrans status to our canonical status
            $transactionStatus = match(true) {
                $status === 'capture' && $fraudStatus === 'accept' => 'paid',
                $status === 'settlement'                           => 'paid',
                $status === 'deny'                                 => 'failed',
                $status === 'cancel'                               => 'failed',
                $status === 'expire'                               => 'expired',
                $status === 'failure'                              => 'failed',
                default                                            => 'pending',
            };

            return new PaymentWebhookResult(
                success:              true,
                ticketCode:          $orderId,
                transactionStatus:    $transactionStatus,
                gatewayTransactionId: $transactionId,
                amount:               $grossAmount,
                paymentMethod:        $paymentType,
                paidAt:               $settlementTime,
                rawPayload:           $payload,
            );

        } catch (\Throwable $e) {
            Log::error('Midtrans webhook processing failed', ['error' => $e->getMessage()]);
            return new PaymentWebhookResult(
                success:              false,
                ticketCode:          '',
                transactionStatus:    'failed',
                gatewayTransactionId: '',
                amount:               null,
                paymentMethod:        null,
                paidAt:               null,
                rawPayload:           $payload,
                errorMessage:         $e->getMessage(),
            );
        }
    }

    public function verifyWebhookSignature(array $payload, array $headers): bool
    {
        $serverKey   = config('payment.midtrans.server_key');
        $orderId     = $payload['order_id']          ?? '';
        $statusCode  = $payload['status_code']       ?? '';
        $grossAmount = $payload['gross_amount']       ?? '';

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        $received = $payload['signature_key']        ?? '';

        return hash_equals($expected, $received);
    }

    // ─── Helpers ──────────────────────────────────────────────

    private function buildItemDetails(Ticket $ticket): array
    {
        $items = [];
        $poName = config('sipetik.po.name');

        // Each passenger = one item
        foreach ($ticket->passengers as $idx => $passenger) {
            $items[] = [
                'id'       => "SEAT-{$passenger->seat_number}",
                'price'    => $passenger->seat_price,
                'quantity' => 1,
                'name'     => "Tiket {$poName} - Kursi {$passenger->seat_number} ({$passenger->name})",
            ];
        }

        // Service fee
        if ($ticket->service_fee > 0) {
            $items[] = [
                'id'       => 'SERVICE_FEE',
                'price'    => $ticket->service_fee,
                'quantity' => 1,
                'name'     => 'Biaya Layanan',
            ];
        }

        // Discount
        if ($ticket->discount > 0) {
            $items[] = [
                'id'       => 'DISCOUNT',
                'price'    => -$ticket->discount,
                'quantity' => 1,
                'name'     => "Diskon Promo {$ticket->promo_code}",
            ];
        }

        return $items;
    }
}
