<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Enums\PaymentStatus;
use App\Models\Ticket;
use App\Models\Payment;
use App\Services\Payment\PaymentGatewayManager;
use App\Helpers\Rupiah;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class PaymentController extends Controller
{
    public function __construct(private PaymentGatewayManager $gatewayManager) {}

    public function show(Ticket $ticket): Response|RedirectResponse
    {
        if ($ticket->user_id && $ticket->user_id !== auth()->id()) abort(403);
        if ($ticket->status === TicketStatus::Confirmed) {
            return redirect()->route('payment.success', ['ticket' => $ticket->code]);
        }
        if ($ticket->is_expired) {
            $ticket->markAsExpired();
            return redirect()->route('home')->with('error', 'Ticket telah kadaluarsa.');
        }

        $ticket->load(['schedule.route.originCity','schedule.route.destinationCity',
            'schedule.bus.busType','stop','stop','passengers','latestPayment']);

        $activeGateway = $this->gatewayManager->activeGateway();

        return Inertia::render('Payment/Show', [
            'ticket' => [
                'code'               => $ticket->code,
                'status'             => $ticket->status->value,
                'status_label'       => $ticket->status->label(),
                'total_amount'       => $ticket->total_amount,
                'total_formatted'    => $ticket->formatted_total,
                'subtotal'           => $ticket->subtotal,
                'service_fee'        => $ticket->service_fee,
                'service_fee_formatted' => $ticket->formatted_service_fee,
                'discount'           => $ticket->discount,
                'expires_at'         => $ticket->expires_at->toIso8601String(),
                'travel_date'        => $ticket->travel_date->format('Y-m-d'),
                'travel_date_label'  => $ticket->travel_date->locale('id')->translatedFormat('l, d F Y'),
                'departure_time'     => substr($ticket->departure_time, 0, 5),
                'passenger_count'    => $ticket->passenger_count,
                'seat_numbers'       => $ticket->seat_numbers,
                'contact_name'       => $ticket->contact_name,
                'contact_email'      => $ticket->contact_email,
                'contact_phone'      => $ticket->contact_phone,
            ],
            'schedule' => [
                'origin_city'      => $ticket->schedule->route->originCity->name,
                'destination_city' => $ticket->schedule->route->destinationCity->name,
                'bus_name'         => $ticket->schedule->bus->name,
                'bus_class_label'  => $ticket->schedule->bus->busType->name,
                'departure_time'   => substr($ticket->schedule->departure_time, 0, 5),
                'arrival_time'     => substr($ticket->schedule->arrival_time, 0, 5),
                'arrival_day_offset' => $ticket->schedule->arrival_day_offset,
            ],
            'stop' => ['name' => $ticket->stop->name, 'address' => $ticket->stop->address, 'pickup_time' => substr($ticket->departure_time, 0, 5)],
            'stop'     => ['name' => $ticket->stop->name, 'address' => $ticket->stop->address],
            'passengers'    => $ticket->passengers->map(fn($p) => ['name' => $p->name, 'seat_number' => $p->seat_number, 'gender' => $p->gender])->toArray(),
            'latestPayment' => $ticket->latestPayment ? [
                'gateway'      => $ticket->latestPayment->gateway,
                'snap_token'   => $ticket->latestPayment->gateway_response['snap_token']   ?? null,
                'redirect_url' => $ticket->latestPayment->gateway_response['redirect_url'] ?? null,
                'status'       => $ticket->latestPayment->status->value,
            ] : null,
            'activeGateway'     => $activeGateway,
            'midtransClientKey' => config('payment.midtrans.client_key'),
            'poName'            => config('sipetik.po.name'),
            'poWhatsapp'        => config('sipetik.po.whatsapp'),
        ]);
    }

    public function process(Request $request, Ticket $ticket): JsonResponse
    {
        if ($ticket->user_id && $ticket->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }
        if ($ticket->status !== TicketStatus::Pending) {
            return response()->json(['success' => false, 'message' => 'Status ticket tidak valid.'], 422);
        }
        if ($ticket->is_expired) {
            $ticket->markAsExpired();
            return response()->json(['success' => false, 'message' => 'Ticket sudah kadaluarsa.'], 410);
        }

        try {
            $gateway = $this->gatewayManager->driver();
            $result  = $gateway->createCharge($ticket);

            if (!$result->success) {
                return response()->json(['success' => false, 'message' => 'Gagal membuat pembayaran: ' . $result->errorMessage], 500);
            }

            $payment = Payment::create([
                'ticket_id'             => $ticket->id,
                'gateway'                => $result->gateway,
                'payment_method'         => $result->paymentMethod,
                'gateway_transaction_id' => $result->gatewayTransactionId,
                'gateway_order_id'       => $result->gatewayOrderId,
                'va_number'              => $result->vaNumber,
                'payment_code'           => $result->paymentCode,
                'amount'                 => $result->amount,
                'currency'               => 'IDR',
                'status'                 => PaymentStatus::Pending->value,
                'gateway_response'       => array_merge($result->rawResponse, [
                    'snap_token'   => $result->snapToken,
                    'redirect_url' => $result->redirectUrl,
                ]),
                'expires_at' => $result->expiresAt ? \Carbon\Carbon::parse($result->expiresAt) : $ticket->expires_at,
            ]);

            return response()->json([
                'success'      => true,
                'payment_id'   => $payment->id,
                'gateway'      => $result->gateway,
                'snap_token'   => $result->snapToken,
                'redirect_url' => $result->redirectUrl,
                'expires_at'   => $result->expiresAt,
            ]);

        } catch (\Throwable $e) {
            Log::error('Payment process error', ['ticket' => $ticket->code, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan sistem.'], 500);
        }
    }

    public function midtransWebhook(Request $request) { return $this->processWebhook($request, 'midtrans'); }
    public function xenditWebhook(Request $request)   { return $this->processWebhook($request, 'xendit'); }
    public function dokuWebhook(Request $request)     { return $this->processWebhook($request, 'doku'); }

    private function processWebhook(Request $request, string $gatewayName)
    {
        $payload = $request->all();
        $headers = array_map(fn($v) => is_array($v) ? $v[0] : $v, $request->headers->all());

        try {
            $gateway = $this->gatewayManager->driver($gatewayName);
            if (!$gateway->verifyWebhookSignature($payload, $headers)) {
                return response()->json(['status' => 'invalid_signature'], 401);
            }

            $result = $gateway->handleWebhook($payload);
            if (!$result->success || !$result->ticketCode) {
                return response()->json(['status' => 'ignored'], 200);
            }

            $ticket = Ticket::where('code', $result->ticketCode)->first();
            if (!$ticket) return response()->json(['status' => 'not_found'], 404);

            $payment = Payment::where('ticket_id', $ticket->id)->where('gateway', $gatewayName)->latest()->first();
            if ($payment) {
                $payment->update([
                    'status'          => match($result->transactionStatus) {
                        'paid'    => PaymentStatus::Success->value,
                        'failed'  => PaymentStatus::Failed->value,
                        'expired' => PaymentStatus::Expired->value,
                        default   => PaymentStatus::Processing->value,
                    },
                    'webhook_payload' => $payload,
                    'paid_at'         => $result->transactionStatus === 'paid' ? now() : null,
                ]);
            }

            match($result->transactionStatus) {
                'paid'    => $ticket->markAsConfirmed(),
                'failed'  => $ticket->markAsCancelled('Pembayaran gagal'),
                'expired' => $ticket->markAsExpired(),
                default   => null,
            };

            if ($result->transactionStatus === 'paid') {
                dispatch(new \App\Jobs\SendTicketConfirmation($ticket));
            }

            return response()->json(['status' => 'ok'], 200);

        } catch (\Throwable $e) {
            Log::error("Webhook error [{$gatewayName}]", ['error' => $e->getMessage()]);
            return response()->json(['status' => 'error'], 500);
        }
    }

    public function success(Ticket $ticket): Response
    {
        $ticket->load(['schedule.route.originCity', 'schedule.route.destinationCity', 'passengers', 'stop']);
        return Inertia::render('Payment/Success', [
            'ticket' => [
                'code'              => $ticket->code,
                'total_formatted'   => $ticket->formatted_total,
                'travel_date_label' => $ticket->travel_date->locale('id')->translatedFormat('l, d F Y'),
                'departure_time'    => substr($ticket->departure_time, 0, 5),
                'origin_city'       => $ticket->schedule->route->originCity->name ?? '',
                'destination_city'  => $ticket->schedule->route->destinationCity->name ?? '',
                'passenger_count'   => $ticket->passenger_count,
                'seat_numbers'      => $ticket->seat_numbers,
                'contact_email'     => $ticket->contact_email,
                'boarding_point'    => $ticket->stop->name ?? '',
                'passengers'        => $ticket->passengers->map(fn($p) => ['name' => $p->name, 'seat_number' => $p->seat_number])->toArray(),
            ],
            'poName'     => config('sipetik.po.name'),
            'poWhatsapp' => config('sipetik.po.whatsapp'),
        ]);
    }

    public function failed(Ticket $ticket): Response
    {
        return Inertia::render('Payment/Failed', [
            'ticket'    => ['code' => $ticket->code, 'total_formatted' => Rupiah::format($ticket->total_amount)],
            'poWhatsapp' => config('sipetik.po.whatsapp'),
        ]);
    }
}
