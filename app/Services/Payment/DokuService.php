<?php

namespace App\Services\Payment;

use App\Models\Booking;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DokuService implements PaymentGatewayInterface
{
    private string $baseUrl;
    private string $clientId;
    private string $secretKey;

    public function __construct()
    {
        $this->baseUrl   = config('payment.doku.base_url', 'https://api-sandbox.doku.com');
        $this->clientId  = config('payment.doku.client_id', '');
        $this->secretKey = config('payment.doku.secret_key', '');
    }

    public function getGatewayName(): string { return 'doku'; }

    public function createCharge(Booking $booking): PaymentResult
    {
        try {
            $requestId  = 'SPT-' . uniqid();
            $requestDate = now()->format('Y-m-d\TH:i:sP');

            $body = [
                'order'   => [
                    'invoice_number' => $booking->code,
                    'line_items'     => $this->buildLineItems($booking),
                    'amount'         => $booking->total_amount,
                    'currency'       => 'IDR',
                    'callback_url'   => route('webhook.doku'),
                    'callback_url_cancel' => route('payment.failed', ['booking' => $booking->code]),
                ],
                'payment' => [
                    'payment_due_date' => config('sipetik.booking.expiry_minutes', 30),
                ],
                'customer' => [
                    'name'  => $booking->contact_name,
                    'email' => $booking->contact_email,
                    'phone' => $booking->contact_phone,
                ],
            ];

            $bodyJson  = json_encode($body);
            $digest    = base64_encode(hash('sha256', $bodyJson, true));
            $signature = $this->generateSignature($requestId, $requestDate, $digest);

            $response = Http::withHeaders([
                'Client-Id'      => $this->clientId,
                'Request-Id'     => $requestId,
                'Request-Timestamp' => $requestDate,
                'Signature'      => "HMACSHA256={$signature}",
                'Content-Type'   => 'application/json',
            ])->post("{$this->baseUrl}/checkout/v1/payment", $body);

            if (!$response->successful()) {
                return PaymentResult::failed('doku', $response->json('error.message', 'DOKU error'));
            }

            $data = $response->json();
            $checkoutUrl = $data['response']['payment']['url'] ?? null;

            return new PaymentResult(
                success:              true,
                gateway:              'doku',
                gatewayTransactionId: $data['response']['session']['id'] ?? $requestId,
                gatewayOrderId:       $booking->code,
                amount:               $booking->total_amount,
                paymentMethod:        'checkout',
                vaNumber:             null,
                paymentCode:          null,
                redirectUrl:          $checkoutUrl,
                snapToken:            null,
                qrString:             null,
                expiresAt:            $booking->expires_at->toIso8601String(),
                rawResponse:          $data,
            );

        } catch (\Throwable $e) {
            Log::error('DOKU createCharge failed', ['booking' => $booking->code, 'error' => $e->getMessage()]);
            return PaymentResult::failed('doku', $e->getMessage());
        }
    }

    public function handleWebhook(array $payload): PaymentWebhookResult
    {
        $invoiceNumber = $payload['ORDER']['INVOICE_NUMBER'] ?? ($payload['order']['invoice_number'] ?? '');
        $resultCode    = $payload['TRANSACTION']['STATUS']   ?? ($payload['transaction']['status']   ?? '');
        $transId       = $payload['TRANSACTION']['ID']       ?? ($payload['transaction']['id']       ?? '');
        $amount        = (int) ($payload['TRANSACTION']['AMOUNT'] ?? ($payload['transaction']['amount'] ?? 0));

        $transactionStatus = match(strtoupper($resultCode)) {
            'SUCCESS', 'CAPTURED' => 'paid',
            'FAILED', 'DECLINED'  => 'failed',
            'EXPIRED'             => 'expired',
            default               => 'pending',
        };

        return new PaymentWebhookResult(
            success:              true,
            bookingCode:          $invoiceNumber,
            transactionStatus:    $transactionStatus,
            gatewayTransactionId: $transId,
            amount:               $amount,
            paymentMethod:        $payload['PAYMENT']['CHANNEL'] ?? null,
            paidAt:               now()->toIso8601String(),
            rawPayload:           $payload,
        );
    }

    public function verifyWebhookSignature(array $payload, array $headers): bool
    {
        // DOKU uses HMAC-SHA256 on a specific string combination
        $clientId      = $this->clientId;
        $requestId     = $headers['Request-Id']        ?? '';
        $requestDate   = $headers['Request-Timestamp'] ?? '';
        $targetPath    = $headers['Target-Path']       ?? '/webhook/payment/doku';
        $bodyDigest    = base64_encode(hash('sha256', json_encode($payload), true));

        $signatureComponents = "Client-Id:{$clientId}\nRequest-Id:{$requestId}\n"
            . "Request-Timestamp:{$requestDate}\nTarget-Path:{$targetPath}\n"
            . "Digest:{$bodyDigest}";

        $computed = base64_encode(hash_hmac('sha256', $signatureComponents, $this->secretKey, true));
        $received = ltrim($headers['Signature'] ?? '', 'HMACSHA256=');

        return hash_equals($computed, $received);
    }

    private function generateSignature(string $requestId, string $requestDate, string $digest): string
    {
        $targetPath = '/checkout/v1/payment';
        $components = "Client-Id:{$this->clientId}\nRequest-Id:{$requestId}\n"
            . "Request-Timestamp:{$requestDate}\nTarget-Path:{$targetPath}\nDigest:{$digest}";

        return base64_encode(hash_hmac('sha256', $components, $this->secretKey, true));
    }

    private function buildLineItems(Booking $booking): array
    {
        $items = [];
        foreach ($booking->passengers as $p) {
            $items[] = [
                'id'      => $p->seat_number,
                'name'    => "Tiket Bus - Kursi {$p->seat_number}",
                'price'   => $p->seat_price,
                'quantity'=> 1,
                'type'    => 'GOODS',
                'url'     => config('app.url'),
                'image'   => config('app.url') . '/images/og-srdbus.jpg',
            ];
        }
        return $items;
    }
}
