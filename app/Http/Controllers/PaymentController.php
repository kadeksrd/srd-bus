<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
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

    public function show(Booking $booking): Response|RedirectResponse
    {
        if ($booking->user_id && $booking->user_id !== auth()->id()) abort(403);
        if ($booking->status === BookingStatus::Confirmed) {
            return redirect()->route('payment.success', ['booking' => $booking->code]);
        }
        if ($booking->is_expired) {
            $booking->markAsExpired();
            return redirect()->route('home')->with('error', 'Booking telah kadaluarsa.');
        }

        $booking->load(['schedule.route.originCity','schedule.route.destinationCity',
            'schedule.bus.busType','boardingPoint','dropPoint','passengers','latestPayment']);

        $activeGateway = $this->gatewayManager->activeGateway();

        return Inertia::render('Payment/Show', [
            'booking' => [
                'code'               => $booking->code,
                'status'             => $booking->status->value,
                'status_label'       => $booking->status->label(),
                'total_amount'       => $booking->total_amount,
                'total_formatted'    => $booking->formatted_total,
                'subtotal'           => $booking->subtotal,
                'service_fee'        => $booking->service_fee,
                'service_fee_formatted' => $booking->formatted_service_fee,
                'discount'           => $booking->discount,
                'expires_at'         => $booking->expires_at->toIso8601String(),
                'travel_date'        => $booking->travel_date->format('Y-m-d'),
                'travel_date_label'  => $booking->travel_date->locale('id')->translatedFormat('l, d F Y'),
                'departure_time'     => substr($booking->departure_time, 0, 5),
                'passenger_count'    => $booking->passenger_count,
                'seat_numbers'       => $booking->seat_numbers,
                'contact_name'       => $booking->contact_name,
                'contact_email'      => $booking->contact_email,
                'contact_phone'      => $booking->contact_phone,
            ],
            'schedule' => [
                'origin_city'      => $booking->schedule->route->originCity->name,
                'destination_city' => $booking->schedule->route->destinationCity->name,
                'bus_name'         => $booking->schedule->bus->name,
                'bus_class_label'  => $booking->schedule->bus->busType->name,
                'departure_time'   => substr($booking->schedule->departure_time, 0, 5),
                'arrival_time'     => substr($booking->schedule->arrival_time, 0, 5),
                'arrival_day_offset' => $booking->schedule->arrival_day_offset,
            ],
            'boardingPoint' => ['name' => $booking->boardingPoint->name, 'address' => $booking->boardingPoint->address, 'pickup_time' => substr($booking->departure_time, 0, 5)],
            'dropPoint'     => ['name' => $booking->dropPoint->name, 'address' => $booking->dropPoint->address],
            'passengers'    => $booking->passengers->map(fn($p) => ['name' => $p->name, 'seat_number' => $p->seat_number, 'gender' => $p->gender])->toArray(),
            'latestPayment' => $booking->latestPayment ? [
                'gateway'      => $booking->latestPayment->gateway,
                'snap_token'   => $booking->latestPayment->gateway_response['snap_token']   ?? null,
                'redirect_url' => $booking->latestPayment->gateway_response['redirect_url'] ?? null,
                'status'       => $booking->latestPayment->status->value,
            ] : null,
            'activeGateway'     => $activeGateway,
            'midtransClientKey' => config('payment.midtrans.client_key'),
            'poName'            => config('sipetik.po.name'),
            'poWhatsapp'        => config('sipetik.po.whatsapp'),
        ]);
    }

    public function process(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->user_id && $booking->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }
        if ($booking->status !== BookingStatus::Pending) {
            return response()->json(['success' => false, 'message' => 'Status booking tidak valid.'], 422);
        }
        if ($booking->is_expired) {
            $booking->markAsExpired();
            return response()->json(['success' => false, 'message' => 'Booking sudah kadaluarsa.'], 410);
        }

        try {
            $gateway = $this->gatewayManager->driver();
            $result  = $gateway->createCharge($booking);

            if (!$result->success) {
                return response()->json(['success' => false, 'message' => 'Gagal membuat pembayaran: ' . $result->errorMessage], 500);
            }

            $payment = Payment::create([
                'booking_id'             => $booking->id,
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
                'expires_at' => $result->expiresAt ? \Carbon\Carbon::parse($result->expiresAt) : $booking->expires_at,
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
            Log::error('Payment process error', ['booking' => $booking->code, 'error' => $e->getMessage()]);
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
            if (!$result->success || !$result->bookingCode) {
                return response()->json(['status' => 'ignored'], 200);
            }

            $booking = Booking::where('code', $result->bookingCode)->first();
            if (!$booking) return response()->json(['status' => 'not_found'], 404);

            $payment = Payment::where('booking_id', $booking->id)->where('gateway', $gatewayName)->latest()->first();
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
                'paid'    => $booking->markAsConfirmed(),
                'failed'  => $booking->markAsCancelled('Pembayaran gagal'),
                'expired' => $booking->markAsExpired(),
                default   => null,
            };

            if ($result->transactionStatus === 'paid') {
                dispatch(new \App\Jobs\SendBookingConfirmation($booking));
            }

            return response()->json(['status' => 'ok'], 200);

        } catch (\Throwable $e) {
            Log::error("Webhook error [{$gatewayName}]", ['error' => $e->getMessage()]);
            return response()->json(['status' => 'error'], 500);
        }
    }

    public function success(Booking $booking): Response
    {
        $booking->load(['schedule.route.originCity', 'schedule.route.destinationCity', 'passengers', 'boardingPoint']);
        return Inertia::render('Payment/Success', [
            'booking' => [
                'code'              => $booking->code,
                'total_formatted'   => $booking->formatted_total,
                'travel_date_label' => $booking->travel_date->locale('id')->translatedFormat('l, d F Y'),
                'departure_time'    => substr($booking->departure_time, 0, 5),
                'origin_city'       => $booking->schedule->route->originCity->name ?? '',
                'destination_city'  => $booking->schedule->route->destinationCity->name ?? '',
                'passenger_count'   => $booking->passenger_count,
                'seat_numbers'      => $booking->seat_numbers,
                'contact_email'     => $booking->contact_email,
                'boarding_point'    => $booking->boardingPoint->name ?? '',
                'passengers'        => $booking->passengers->map(fn($p) => ['name' => $p->name, 'seat_number' => $p->seat_number])->toArray(),
            ],
            'poName'     => config('sipetik.po.name'),
            'poWhatsapp' => config('sipetik.po.whatsapp'),
        ]);
    }

    public function failed(Booking $booking): Response
    {
        return Inertia::render('Payment/Failed', [
            'booking'    => ['code' => $booking->code, 'total_formatted' => Rupiah::format($booking->total_amount)],
            'poWhatsapp' => config('sipetik.po.whatsapp'),
        ]);
    }
}
