<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Route;
use App\Models\Schedule;
use App\Http\Requests\SearchRequest;
use App\Helpers\Rupiah;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Carbon\Carbon;

class SearchController extends Controller
{
    public function index(SearchRequest $request): Response
    {
        $originCity      = City::where('slug', $request->asal)->firstOrFail();
        $destinationCity = City::where('slug', $request->tujuan)->firstOrFail();
        $travelDate      = Carbon::parse($request->tanggal);
        $passengers      = (int) $request->penumpang;

        // Query jadwal yang tersedia
        $schedulesQuery = Schedule::with([
                'bus.busType',
                'route.originCity',
                'route.destinationCity',
                'boardingPoints' => fn ($q) => $q->where('schedule_boarding_points.is_active', true)
                                                   ->orderByPivot('sort_order'),
                'dropPoints'     => fn ($q) => $q->where('schedule_drop_points.is_active', true)
                                                   ->orderByPivot('sort_order'),
            ])
            ->active()
            ->forDate($travelDate)
            ->forRoute($originCity->id, $destinationCity->id);

        $rawSchedules = $schedulesQuery->get();

        // Hitung available seats & format data untuk frontend
        $schedules = $rawSchedules->map(function (Schedule $schedule) use ($travelDate, $passengers) {
            $availableSeats = $schedule->getAvailableSeatsForDate($travelDate->format('Y-m-d'));

            // Skip jika kursi tidak cukup
            if ($availableSeats < $passengers) {
                return null;
            }

            $facilities = $schedule->getAllFacilities();
            $facilityConfig = config('sipetik.facilities', []);

            return [
                'id'               => $schedule->id,
                'slug'             => $schedule->slug,
                'bus_name'         => $schedule->bus->name,
                'bus_class'        => $schedule->bus->busType->class,
                'bus_class_label'  => $schedule->bus->busType->name,
                'bus_number_plate' => $schedule->bus->number_plate,
                'bus_brand'        => $schedule->bus->brand,
                'bus_model'        => $schedule->bus->model,

                'departure_time'   => substr($schedule->departure_time, 0, 5),
                'arrival_time'     => substr($schedule->arrival_time, 0, 5),
                'arrival_day_offset' => $schedule->arrival_day_offset,
                'duration_minutes' => $schedule->duration_minutes,
                'duration_label'   => $schedule->formatted_duration,

                'base_price'       => $schedule->base_price,
                'price_formatted'  => Rupiah::format($schedule->base_price),
                'total_price'      => $schedule->base_price * $passengers,
                'total_price_formatted' => Rupiah::format($schedule->base_price * $passengers),

                'total_seats'      => $schedule->total_seats,
                'available_seats'  => $availableSeats,

                'facilities'       => collect($facilities)->map(fn ($key) => [
                    'key'   => $key,
                    'label' => $facilityConfig[$key]['label'] ?? $key,
                    'icon'  => $facilityConfig[$key]['icon']  ?? $key,
                ])->values()->toArray(),

                'boarding_points'  => $schedule->boardingPoints->map(fn ($bp) => [
                    'id'          => $bp->id,
                    'name'        => $bp->name,
                    'short_name'  => $bp->short_name,
                    'pickup_time' => $bp->pivot->pickup_time
                        ? substr($bp->pivot->pickup_time, 0, 5)
                        : substr($schedule->departure_time, 0, 5),
                    'type'        => $bp->type,
                    'address'     => $bp->address,
                ])->values()->toArray(),

                'drop_points'      => $schedule->dropPoints->map(fn ($dp) => [
                    'id'               => $dp->id,
                    'name'             => $dp->name,
                    'short_name'       => $dp->short_name,
                    'estimated_arrival'=> $dp->pivot->estimated_arrival_time
                        ? substr($dp->pivot->estimated_arrival_time, 0, 5)
                        : substr($schedule->arrival_time, 0, 5),
                    'arrival_day_offset' => $dp->pivot->arrival_day_offset ?? $schedule->arrival_day_offset,
                    'type'             => $dp->type,
                ])->values()->toArray(),
            ];
        })->filter()->values();

        // Sorting options
        $sortBy = $request->get('sort', 'departure');
        $schedules = $this->sortSchedules($schedules, $sortBy);

        // Filter by bus class if requested
        if ($request->filled('kelas')) {
            $schedules = $schedules->filter(fn ($s) =>
                $s['bus_class'] === $request->kelas
            )->values();
        }

        // Filter by departure time range
        if ($request->filled('jam')) {
            $schedules = $this->filterByTime($schedules, $request->jam);
        }

        // SEO meta
        $seoTitle = "Tiket Bus {$originCity->name} ke {$destinationCity->name} - "
            . $travelDate->locale('id')->translatedFormat('d F Y')
            . ' | ' . config('sipetik.po.name');

        return Inertia::render('Search/Index', [
            'schedules'       => $schedules,
            'origin'          => [
                'id'       => $originCity->id,
                'name'     => $originCity->name,
                'slug'     => $originCity->slug,
                'province' => $originCity->province,
            ],
            'destination'     => [
                'id'       => $destinationCity->id,
                'name'     => $destinationCity->name,
                'slug'     => $destinationCity->slug,
                'province' => $destinationCity->province,
            ],
            'travelDate'      => $travelDate->format('Y-m-d'),
            'travelDateLabel' => $travelDate->locale('id')->translatedFormat('l, d F Y'),
            'passengers'      => $passengers,
            'totalFound'      => $schedules->count(),
            'sortBy'          => $sortBy,
            'filters'         => [
                'kelas' => $request->get('kelas'),
                'jam'   => $request->get('jam'),
            ],
            'allCities'       => City::active()->orderByDesc('popularity')
                ->get(['id', 'name', 'slug', 'province', 'code']),
            'meta'            => [
                'title'       => $seoTitle,
                'description' => "Pesan tiket bus " . config('sipetik.po.name')
                    . " rute {$originCity->name} - {$destinationCity->name} "
                    . $travelDate->locale('id')->translatedFormat('d F Y')
                    . ". Harga terbaik, pilih kursi sendiri, bayar mudah.",
            ],
        ]);
    }

    /**
     * SEO-friendly URL: /bus/jakarta-ke-yogyakarta
     */
    public function seoRoute(Request $request, string $origin, string $destination): Response
    {
        $today = now()->format('Y-m-d');

        return $this->index(new SearchRequest(array_merge($request->all(), [
            'asal'      => $origin,
            'tujuan'    => $destination,
            'tanggal'   => $request->get('tanggal', $today),
            'penumpang' => $request->get('penumpang', 1),
        ])));
    }

    // ─── Helpers ───────────────────────────────────────────

    private function sortSchedules($schedules, string $sort)
    {
        return match($sort) {
            'termurah'  => $schedules->sortBy('base_price')->values(),
            'tercepat'  => $schedules->sortBy('duration_minutes')->values(),
            'berangkat' => $schedules->sortBy('departure_time')->values(),
            'tiba'      => $schedules->sortBy('arrival_time')->values(),
            default     => $schedules->sortBy('departure_time')->values(),
        };
    }

    private function filterByTime($schedules, string $range)
    {
        [$start, $end] = explode('-', $range);
        return $schedules->filter(function ($s) use ($start, $end) {
            $dep = $s['departure_time'];
            return $dep >= $start && $dep <= $end;
        })->values();
    }
}
