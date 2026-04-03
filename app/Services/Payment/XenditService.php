<?php

namespace App\Services\Payment;

use App\Models\Ticket;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class XenditService implements PaymentGatewayInterface
{
    private string $baseUrl;
    private string $secretKey;

    public function __construct()
    {
        $this->baseUrl   = config('payment.xendit.base_url', 'https://api.xendit.co');
        $this->secretKey = config('payment.xendit.secret_key', '');
    }

    public function getGatewayName(): string { return 'xendit'; }

    public function createCharge(Ticket $ticket): PaymentResult
    {
        try {
            $payload = [
                'external_id'      => $ticket->code,
                'amount'           => $ticket->total_amount,
                'currency'         => 'IDR',
                'description'      => "Tiket Bus " . config('sipetik.po.name')
                    . " - " . $ticket->code,
                'customer'         => [
                    'given_names'  => $ticket->contact_name,
                    'email'        => $ticket->contact_email,
                    'mobile_number'=> $ticket->contact_phone,
                ],
                'success_redirect_url' => route('payment.success', ['ticket' => $ticket->code]),
                'failure_redirect_url' => route('payment.failed',  ['ticket' => $ticket->code]),
                'payment_methods'  => [
                    'BCA', 'BNI', 'BRI', 'MANDIRI', 'PERMATA', 'BSI',
                    'OVO', 'DANA', 'SHOPEEPAY', 'LINKAJA',
                    'ALFAMART', 'INDOMARET', 'QRIS',
                ],
                'invoice_duration' => config('sipetik.ticket.expiry_minutes', 30) * 60,
                'items'            => $this->buildItems($ticket),
                'fees'             => $ticket->service_fee > 0
                    ? [['type' => 'LAYANAN', 'value' => $ticket->service_fee]]
                    : [],
            ];

            $response = Http::withBasicAuth($this->secretKey, '')
                ->post("{$this->baseUrl}/v2/invoices", $payload);

            if (!$response->successful()) {
                return PaymentResult::failed('xendit', $response->json('message', 'Xendit error'));
            }

            $data = $response->json();

            return new PaymentResult(
                success:              true,
                gateway:              'xendit',
                gatewayTransactionId: $data['id'],
                gatewayOrderId:       $ticket->code,
                amount:               $ticket->total_amount,
                paymentMethod:        'invoice',
                vaNumber:             null,
                paymentCode:          null,
                redirectUrl:          $data['invoice_url'],
                snapToken:            null,
                qrString:             null,
                expiresAt:            $data['expiry_date'] ?? $ticket->expires_at->toIso8601String(),
                rawResponse:          $data,
            );

        } catch (\Throwable $e) {
            Log::error('Xendit createCharge failed', ['ticket' => $ticket->code, 'error' => $e->getMessage()]);
            return PaymentResult::failed('xendit', $e->getMessage());
        }
    }

    public function handleWebhook(array $payload): PaymentWebhookResult
    {
        $status     = strtoupper($payload['status'] ?? '');
        $externalId = $payload['external_id']       ?? '';
        $id         = $payload['id']                ?? '';
        $paidAmount = (int) ($payload['paid_amount']?? 0);
        $paidAt     = $payload['paid_at']           ?? null;
        $paymentMethod = $payload['payment_method'] ?? null;

        $transactionStatus = match($status) {
            'PAID'    => 'paid',
            'SETTLED' => 'paid',
            'EXPIRED' => 'expired',
            default   => 'pending',
        };

        return new PaymentWebhookResult(
            success:              true,
            ticketCode:          $externalId,
            transactionStatus:    $transactionStatus,
            gatewayTransactionId: $id,
            amount:               $paidAmount,
            paymentMethod:        $paymentMethod,
            paidAt:               $paidAt,
            rawPayload:           $payload,
        );
    }

    public function verifyWebhookSignature(array $payload, array $headers): bool
    {
        $webhookToken = config('payment.xendit.webhook_token');
        $incoming     = $headers['x-callback-token'] ?? $headers['X-CALLBACK-TOKEN'] ?? '';
        return hash_equals($webhookToken, $incoming);
    }

    private function buildItems(Ticket $ticket): array
    {
        $items = [];
        foreach ($ticket->passengers as $passenger) {
            $items[] = [
                'name'     => "Kursi {$passenger->seat_number} - {$passenger->name}",
                'quantity' => 1,
                'price'    => $passenger->seat_price,
                'category' => 'BUS_TICKET',
            ];
        }
        return $items;
    }
}
