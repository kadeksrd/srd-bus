<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Booking;
use App\Models\BoardingPoint;
use App\Models\DropPoint;
use App\Models\Schedule;
use App\Models\Seat;
use App\Services\BookingService;
use App\Helpers\Rupiah;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    public function __construct(private BookingService $bookingService) {}

    /**
     * Show the checkout page.
     * URL: /checkout/baru?schedule=slug&tanggal=Y-m-d&penumpang=N&kursi=1A,2B
     */
    public function show(Request $request): Response
    {
        $request->validate([
            'schedule'  => ['required', 'exists:schedules,slug'],
            'tanggal'   => ['required', 'date'],
            'penumpang' => ['required', 'integer', 'min:1', 'max:6'],
            'kursi'     => ['required', 'string'],
        ]);

        $schedule    = Schedule::where('slug', $request->schedule)
            ->with(['bus.busType', 'route.originCity', 'route.destinationCity'])
            ->firstOrFail();

        $travelDate  = $request->tanggal;
        $passengers  = (int) $request->penumpang;
        $seatNumbers = explode(',', $request->kursi);

        // Verify seats are still held / available for this session
        $seats = Seat::where('schedule_id', $schedule->id)
            ->where('travel_date', $travelDate)
            ->whereIn('seat_number', $seatNumbers)
            ->get();

        // If any seat got stolen while browsing, redirect back
        foreach ($seats as $seat) {
            if ($seat->status === 'booked') {
                return redirect()->route('seat.show', ['schedule' => $schedule->slug, 'tanggal' => $travelDate, 'penumpang' => $passengers])
                    ->with('error', "Kursi {$seat->seat_number} sudah dipesan orang lain. Silakan pilih kursi lain.");
            }
        }

        // Boarding & drop points for this schedule
        $boardingPoints = $schedule->boardingPoints()
            ->where('schedule_boarding_points.is_active', true)
            ->orderByPivot('sort_order')
            ->get()
            ->map(fn ($bp) => [
                'id'          => $bp->id,
                'name'        => $bp->name,
                'short_name'  => $bp->short_name,
                'type'        => $bp->type,
                'type_label'  => $bp->getTypeLabel(),
                'pickup_time' => $bp->pivot->pickup_time
                    ? substr($bp->pivot->pickup_time, 0, 5)
                    : substr($schedule->departure_time, 0, 5),
                'address'     => $bp->address,
                'phone'       => $bp->phone,
                'whatsapp'    => $bp->whatsapp,
            ])->values()->toArray();

        $dropPoints = $schedule->dropPoints()
            ->where('schedule_drop_points.is_active', true)
            ->orderByPivot('sort_order')
            ->get()
            ->map(fn ($dp) => [
                'id'                => $dp->id,
                'name'              => $dp->name,
                'short_name'        => $dp->short_name,
                'type'              => $dp->type,
                'estimated_arrival' => $dp->pivot->estimated_arrival_time
                    ? substr($dp->pivot->estimated_arrival_time, 0, 5)
                    : substr($schedule->arrival_time, 0, 5),
                'arrival_day_offset'=> $dp->pivot->arrival_day_offset ?? $schedule->arrival_day_offset,
                'address'           => $dp->address,
            ])->values()->toArray();

        // Price calculation
        $subtotal   = $seats->sum('price');
        $serviceFee = config('sipetik.booking.service_fee', 5000);

        // Format seat details for display
        $seatDetails = $seats->map(fn ($s) => [
            'seat_number'     => $s->seat_number,
            'type'            => $s->type,
            'position'        => $s->position,
            'floor'           => $s->floor,
            'price'           => $s->price,
            'price_formatted' => Rupiah::format($s->price),
        ])->toArray();

        $travelDateCarbon = Carbon::parse($travelDate);

        return Inertia::render('Checkout/Index', [
            'schedule' => [
                'id'               => $schedule->id,
                'slug'             => $schedule->slug,
                'bus_name'         => $schedule->bus->name,
                'bus_class_label'  => $schedule->bus->busType->name,
                'departure_time'   => substr($schedule->departure_time, 0, 5),
                'arrival_time'     => substr($schedule->arrival_time, 0, 5),
                'arrival_day_offset' => $schedule->arrival_day_offset,
                'origin_city'      => $schedule->route->originCity->name,
                'destination_city' => $schedule->route->destinationCity->name,
                'duration_label'   => $schedule->formatted_duration,
            ],
            'travelDate'      => $travelDate,
            'travelDateLabel' => $travelDateCarbon->locale('id')->translatedFormat('l, d F Y'),
            'passengers'      => $passengers,
            'seatNumbers'     => $seatNumbers,
            'seatDetails'     => $seatDetails,
            'boardingPoints'  => $boardingPoints,
            'dropPoints'      => $dropPoints,
            'pricing' => [
                'subtotal'            => $subtotal,
                'subtotal_formatted'  => Rupiah::format($subtotal),
                'service_fee'         => $serviceFee,
                'service_fee_formatted' => Rupiah::format($serviceFee),
                'total'               => $subtotal + $serviceFee,
                'total_formatted'     => Rupiah::format($subtotal + $serviceFee),
            ],
            'poName'     => config('sipetik.po.name'),
            'poWhatsapp' => config('sipetik.po.whatsapp'),
        ]);
    }

    /**
     * Process checkout form submission.
     */
    public function submit(Request $request): RedirectResponse
    {
        $request->validate([
            'schedule_slug'     => ['required', 'exists:schedules,slug'],
            'travel_date'       => ['required', 'date'],
            'contact.name'      => ['required', 'string', 'max:100'],
            'contact.phone'     => ['required', 'string', 'max:20'],
            'contact.email'     => ['required', 'email', 'max:100'],
            'contact.whatsapp'  => ['nullable', 'string', 'max:20'],
            'boarding_point_id' => ['required', 'exists:boarding_points,id'],
            'drop_point_id'     => ['required', 'exists:drop_points,id'],
            'passengers'        => ['required', 'array', 'min:1', 'max:6'],
            'passengers.*.name'         => ['required', 'string', 'max:100'],
            'passengers.*.gender'       => ['required', 'in:male,female'],
            'passengers.*.id_type'      => ['required', 'in:ktp,sim,passport,kk'],
            'passengers.*.id_number'    => ['nullable', 'string', 'max:30'],
            'passengers.*.seat_number'  => ['required', 'string'],
            'passengers.*.passenger_type' => ['required', 'in:adult,child'],
            'promo_code'        => ['nullable', 'string', 'max:30'],
        ]);

        $schedule = Schedule::where('slug', $request->schedule_slug)->firstOrFail();

        try {
            $booking = $this->bookingService->createFromCheckout(
                schedule:        $schedule,
                travelDate:      $request->travel_date,
                contactData:     $request->contact,
                passengersData:  $request->passengers,
                boardingPointId: $request->boarding_point_id,
                dropPointId:     $request->drop_point_id,
                promoCode:       $request->promo_code,
            );

            return redirect()->route('payment.show', ['booking' => $booking->code]);

        } catch (\Exception $e) {
            return back()->withErrors(['checkout' => $e->getMessage()])->withInput();
        }
    }
}
