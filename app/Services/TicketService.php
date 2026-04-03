<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketPassenger;
use App\Models\Seat;
use App\Models\Schedule;
use App\Models\Stop;
use App\Models\Promo;
use App\Helpers\TicketCode;
use App\Helpers\Rupiah;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TicketService
{
    /**
     * Create a new ticket from checkout form data.
     */
    public function createFromCheckout(
        Schedule $schedule,
        string   $travelDate,
        array    $contactData,
        array    $passengersData,
        int      $boardingPointId,
        int      $dropPointId,
        ?string  $promoCode = null
    ): Ticket {
        return DB::transaction(function () use (
            $schedule, $travelDate, $contactData, $passengersData,
            $boardingPointId, $dropPointId, $promoCode
        ) {
            $seatNumbers = collect($passengersData)->pluck('seat_number')->toArray();
            $passengers  = count($passengersData);

            // 1. Verify seats are still held by this user
            $seats = Seat::where('schedule_id', $schedule->id)
                ->where('travel_date', $travelDate)
                ->whereIn('seat_number', $seatNumbers)
                ->get();

            foreach ($seats as $seat) {
                if (!in_array($seat->status, ['held', 'available'])) {
                    throw new \Exception("Kursi {$seat->seat_number} sudah tidak tersedia.");
                }
            }

            // 2. Calculate pricing from stop matrix
            $basePrice = \App\Models\SchedulePrice::where('schedule_id', $schedule->id)
                ->where('origin_stop_id', $boardingPointId)
                ->where('destination_stop_id', $dropPointId)
                ->value('price') ?? $schedule->base_price;

            $subtotal   = $basePrice * $passengers;
            $serviceFee = config('sipetik.ticket.service_fee', 5000);
            $discount   = 0;

            // Apply promo if provided
            if ($promoCode) {
                $promo    = $this->validatePromo($promoCode, $subtotal + $serviceFee);
                $discount = $promo ? $this->calculateDiscount($promo, $subtotal + $serviceFee) : 0;
            }

            $total = $subtotal + $serviceFee - $discount;

            // 3. Get stop details for denormalised time fields
            $boardingStop = Stop::findOrFail($boardingPointId);
            $dropStop     = Stop::findOrFail($dropPointId);

            $pickupTime = \DB::table('route_stops')
                ->where('route_id', $schedule->route_id)
                ->where('stop_id', $boardingPointId)
                ->value('departure_time') ?? $schedule->departure_time;

            // 4. Create Ticket record
            $ticket = Ticket::create([
                'code'               => TicketCode::generate(),
                'user_id'            => auth()->id(),
                'schedule_id'        => $schedule->id,
                'po_id'              => $schedule->po_id,
                'travel_date'        => $travelDate,
                'departure_time'     => $pickupTime,
                'arrival_time'       => $schedule->arrival_time,
                'arrival_day_offset' => $schedule->arrival_day_offset,
                'boarding_point_id'  => $boardingPointId,
                'drop_point_id'      => $dropPointId,
                'passenger_count'    => $passengers,
                'seat_numbers'       => $seatNumbers,
                'subtotal'           => $subtotal,
                'service_fee'        => $serviceFee,
                'discount'           => $discount,
                'promo_code'         => $promoCode,
                'total_amount'       => $total,
                'contact_name'       => $contactData['name'],
                'contact_phone'      => $contactData['phone'],
                'contact_email'      => $contactData['email'],
                'contact_whatsapp'   => $contactData['whatsapp'] ?? null,
                'status'             => 'pending',
                'expires_at'         => now()->addMinutes(config('sipetik.ticket.expiry_minutes', 30)),
                'source'             => 'web',
            ]);

            // 5. Create passenger records
            foreach ($passengersData as $idx => $passengerData) {
                $seat = $seats->firstWhere('seat_number', $passengerData['seat_number']);

                TicketPassenger::create([
                    'ticket_id'     => $ticket->id,
                    'name'           => $passengerData['name'],
                    'gender'         => $passengerData['gender'],
                    'id_type'        => $passengerData['id_type']       ?? 'ktp',
                    'id_number'      => $passengerData['id_number']     ?? null,
                    'birth_date'     => $passengerData['birth_date']    ?? null,
                    'phone'          => $passengerData['phone']         ?? null,
                    'seat_number'    => $passengerData['seat_number'],
                    'schedule_seat_id' => $seat?->id,
                    'seat_price'     => $seat?->price ?? 0,
                    'passenger_type' => $passengerData['passenger_type'] ?? 'adult',
                    'sort_order'     => $idx,
                ]);
            }

            // 6. Mark seats as booked and link to ticket
            Seat::where('schedule_id', $schedule->id)
                ->where('travel_date', $travelDate)
                ->whereIn('seat_number', $seatNumbers)
                ->update([
                    'status'     => 'booked',
                    'ticket_id' => $ticket->id,
                ]);

            return $ticket;
        });
    }

    /**
     * Validate a promo code against the current cart.
     */
    private function validatePromo(string $code, int $cartTotal): ?Promo
    {
        $promo = Promo::where('code', strtoupper($code))
            ->where('is_active', true)
            ->where('valid_from', '<=', today())
            ->where('valid_until', '>=', today())
            ->first();

        if (!$promo) return null;
        if ($promo->min_purchase > $cartTotal) return null;
        if ($promo->quota && $promo->used_count >= $promo->quota) return null;

        // Per-user quota check
        if (auth()->check() && $promo->quota_per_user > 0) {
            $used = \App\Models\PromoUsage::where('promo_id', $promo->id)
                ->where('user_id', auth()->id())
                ->count();
            if ($used >= $promo->quota_per_user) return null;
        }

        return $promo;
    }

    private function calculateDiscount(Promo $promo, int $amount): int
    {
        if ($promo->discount_type === 'percent') {
            $discount = (int) ($amount * $promo->discount_value / 100);
            if ($promo->max_discount) {
                $discount = min($discount, $promo->max_discount);
            }
            return $discount;
        }

        return min($promo->discount_value, $amount);
    }
}
