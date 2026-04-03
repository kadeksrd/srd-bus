<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Seat;
use App\Services\SeatGeneratorService;
use App\Helpers\Rupiah;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;
use Carbon\Carbon;

class SeatController extends Controller
{
    public function __construct(private SeatGeneratorService $generator) {}

    public function show(Request $request, Schedule $schedule): Response
    {
        $request->validate([
            'tanggal'   => ['required', 'date', 'after_or_equal:today'],
            'penumpang' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $date       = $request->tanggal;
        $passengers = (int) $request->penumpang;

        $schedule->load(['bus.busType', 'route.originCity', 'route.destinationCity']);
        $this->generator->generateForDate($schedule, $date);

        $this->releaseExpiredHolds($schedule->id, $date);

        $seats = Seat::where('schedule_id', $schedule->id)
            ->where('travel_date', $date)
            ->orderBy('floor')->orderBy('row_number')->orderBy('column_label')
            ->get();

        $travelDate = Carbon::parse($date);

        return Inertia::render('Seat/Index', [
            'schedule' => [
                'id'               => $schedule->id,
                'slug'             => $schedule->slug,
                'bus_name'         => $schedule->bus->name,
                'bus_class'        => $schedule->bus->busType->class,
                'bus_class_label'  => $schedule->bus->busType->name,
                'is_double_deck'   => $schedule->bus->busType->is_double_deck,
                'departure_time'   => substr($schedule->departure_time, 0, 5),
                'arrival_time'     => substr($schedule->arrival_time, 0, 5),
                'arrival_day_offset' => $schedule->arrival_day_offset,
                'origin_city'      => $schedule->route->originCity->name,
                'destination_city' => $schedule->route->destinationCity->name,
                'base_price'       => $schedule->base_price,
                'base_price_formatted' => Rupiah::format($schedule->base_price),
            ],
            'seats'               => $this->formatSeatsForFrontend($seats),
            'floors'              => $seats->pluck('floor')->unique()->sort()->values(),
            'travelDate'          => $date,
            'travelDateLabel'     => $travelDate->locale('id')->translatedFormat('l, d F Y'),
            'passengers'          => $passengers,
            'serviceFee'          => config('sipetik.ticket.service_fee'),
            'serviceFeeFormatted' => Rupiah::format(config('sipetik.ticket.service_fee')),
        ]);
    }

    public function hold(Request $request, Schedule $schedule): JsonResponse
    {
        $request->validate([
            'seat_numbers' => ['required', 'array', 'min:1', 'max:6'],
            'travel_date'  => ['required', 'date'],
        ]);

        $date        = $request->travel_date;
        $seatNumbers = $request->seat_numbers;

        $seats = Seat::where('schedule_id', $schedule->id)
            ->where('travel_date', $date)
            ->whereIn('seat_number', $seatNumbers)
            ->get();

        foreach ($seats as $seat) {
            if (!$seat->isAvailable()) {
                return response()->json([
                    'success' => false,
                    'message' => "Kursi {$seat->seat_number} sudah tidak tersedia.",
                ], 409);
            }
        }

        $holdUntil = now()->addMinutes(10);
        $sessionId = $request->session()->getId();

        Seat::where('schedule_id', $schedule->id)
            ->where('travel_date', $date)
            ->whereIn('seat_number', $seatNumbers)
            ->update([
                'status'          => 'held',
                'held_by_user_id' => auth()->id(),
                'held_by_session' => $sessionId,
                'held_until'      => $holdUntil,
            ]);

        return response()->json([
            'success'      => true,
            'held_until'   => $holdUntil->toIso8601String(),
            'seat_numbers' => $seatNumbers,
        ]);
    }

    public function status(Request $request, Schedule $schedule): JsonResponse
    {
        $date = $request->get('date', today()->format('Y-m-d'));
        $this->releaseExpiredHolds($schedule->id, $date);

        $seats = Seat::where('schedule_id', $schedule->id)
            ->where('travel_date', $date)
            ->get(['seat_number', 'floor', 'status', 'held_until']);

        return response()->json([
            'seats' => $seats->mapWithKeys(fn ($s) => [
                $s->seat_number => ['status' => $s->isAvailable() ? 'available' : $s->status]
            ]),
        ]);
    }

    private function releaseExpiredHolds(int $scheduleId, string $date): void
    {
        Seat::where('schedule_id', $scheduleId)
            ->where('travel_date', $date)
            ->where('status', 'held')
            ->where('held_until', '<', now())
            ->update(['status' => 'available', 'held_by_user_id' => null,
                      'held_by_session' => null, 'held_until' => null]);
    }

    private function formatSeatsForFrontend($seats): array
    {
        $result    = [];
        $sessionId = request()->session()->getId();

        foreach ($seats as $seat) {
            $floor = $seat->floor;
            $row   = $seat->row_number;
            if (!isset($result[$floor]))      $result[$floor] = [];
            if (!isset($result[$floor][$row])) $result[$floor][$row] = [];

            $result[$floor][$row][] = [
                'id'              => $seat->id,
                'seat_number'     => $seat->seat_number,
                'floor'           => $seat->floor,
                'row'             => $seat->row_number,
                'column'          => $seat->column_label,
                'type'            => $seat->type,
                'position'        => $seat->position,
                'is_ladies'       => $seat->is_ladies,
                'price'           => $seat->price,
                'price_formatted' => Rupiah::format($seat->price),
                'status'          => $seat->isAvailable() ? 'available' : $seat->status,
                'is_my_hold'      => $seat->status === 'held' && $seat->held_by_session === $sessionId,
            ];
        }
        return $result;
    }
}
