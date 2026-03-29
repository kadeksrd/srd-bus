<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\City;
use App\Helpers\Rupiah;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Carbon\Carbon;

class TicketController extends Controller
{
    public function show(Request $request, Schedule $schedule): Response
    {
        $request->validate([
            'tanggal'   => ['required', 'date', 'after_or_equal:today'],
            'penumpang' => ['required', 'integer', 'min:1', 'max:' . config('sipetik.booking.max_passengers')],
        ]);

        $travelDate = Carbon::parse($request->tanggal);
        $passengers = (int) $request->penumpang;

        // Eager load semua relasi yang dibutuhkan
        $schedule->load([
            'bus.busType',
            'bus',
            'route.originCity',
            'route.destinationCity',
            'boardingPoints' => fn ($q) => $q->where('schedule_boarding_points.is_active', true)
                                              ->orderByPivot('sort_order'),
            'dropPoints' => fn ($q) => $q->where('schedule_drop_points.is_active', true)
                                         ->orderByPivot('sort_order'),
        ]);

        $availableSeats = $schedule->getAvailableSeatsForDate($travelDate->format('Y-m-d'));
        $allFacilities  = $schedule->getAllFacilities();
        $facilityConfig = config('sipetik.facilities', []);

        // Format boarding points dengan jam jemput
        $boardingPoints = $schedule->boardingPoints->map(fn ($bp) => [
            'id'           => $bp->id,
            'name'         => $bp->name,
            'short_name'   => $bp->short_name,
            'type'         => $bp->type,
            'type_label'   => $bp->getTypeLabel(),
            'pickup_time'  => $bp->pivot->pickup_time
                ? substr($bp->pivot->pickup_time, 0, 5)
                : substr($schedule->departure_time, 0, 5),
            'address'      => $bp->address,
            'kelurahan'    => $bp->kelurahan,
            'kecamatan'    => $bp->kecamatan,
            'kabupaten_kota' => $bp->kabupaten_kota,
            'latitude'     => $bp->latitude,
            'longitude'    => $bp->longitude,
            'google_maps_url' => $bp->google_maps_url,
            'phone'        => $bp->phone,
            'whatsapp'     => $bp->whatsapp,
            'has_waiting_room' => $bp->has_waiting_room,
            'has_toilet'   => $bp->has_toilet,
            'has_parking'  => $bp->has_parking,
            'has_musholla' => $bp->has_musholla,
            'open_time'    => $bp->open_time,
            'close_time'   => $bp->close_time,
            'operational_notes' => $bp->operational_notes,
            'sort_order'   => $bp->pivot->sort_order,
        ])->values()->toArray();

        // Format drop points
        $dropPoints = $schedule->dropPoints->map(fn ($dp) => [
            'id'                  => $dp->id,
            'name'                => $dp->name,
            'short_name'          => $dp->short_name,
            'type'                => $dp->type,
            'estimated_arrival'   => $dp->pivot->estimated_arrival_time
                ? substr($dp->pivot->estimated_arrival_time, 0, 5)
                : substr($schedule->arrival_time, 0, 5),
            'arrival_day_offset'  => $dp->pivot->arrival_day_offset ?? $schedule->arrival_day_offset,
            'address'             => $dp->address,
            'latitude'            => $dp->latitude,
            'longitude'           => $dp->longitude,
            'google_maps_url'     => $dp->google_maps_url,
            'phone'               => $dp->phone,
        ])->values()->toArray();

        // Format semua fasilitas
        $facilities = collect($allFacilities)->map(fn ($key) => [
            'key'   => $key,
            'label' => $facilityConfig[$key]['label'] ?? $key,
            'icon'  => $facilityConfig[$key]['icon']  ?? $key,
        ])->values()->toArray();

        // Harga per kelas kursi (jika ada variasi)
        $priceInfo = [
            'base_price'       => $schedule->base_price,
            'base_formatted'   => Rupiah::format($schedule->base_price),
            'child_price'      => $schedule->child_price,
            'child_formatted'  => $schedule->child_price ? Rupiah::format($schedule->child_price) : null,
            'service_fee'      => config('sipetik.booking.service_fee'),
            'service_fee_formatted' => Rupiah::format(config('sipetik.booking.service_fee')),
            'total_per_person' => $schedule->base_price + config('sipetik.booking.service_fee'),
            'total'            => ($schedule->base_price + config('sipetik.booking.service_fee')) * $passengers,
            'total_formatted'  => Rupiah::format(
                ($schedule->base_price + config('sipetik.booking.service_fee')) * $passengers
            ),
        ];

        // SEO
        $origin      = $schedule->route->originCity;
        $destination = $schedule->route->destinationCity;
        $poName      = config('sipetik.po.name');
        $seoTitle    = "Tiket Bus {$poName} {$origin->name}–{$destination->name} "
            . $travelDate->locale('id')->translatedFormat('d F Y')
            . " {$schedule->formatted_departure_time} | {$poName}";

        return Inertia::render('Ticket/Show', [
            'schedule' => [
                'id'                 => $schedule->id,
                'slug'               => $schedule->slug,
                'bus_name'           => $schedule->bus->name,
                'bus_class'          => $schedule->bus->busType->class,
                'bus_class_label'    => $schedule->bus->busType->name,
                'bus_number_plate'   => $schedule->bus->number_plate,
                'bus_brand'          => $schedule->bus->brand,
                'bus_model'          => $schedule->bus->model,
                'bus_images'         => $schedule->bus->images ?? [],
                'bus_type_config'    => $schedule->bus->busType->layout_config,
                'is_double_deck'     => $schedule->bus->busType->is_double_deck,
                'departure_time'     => substr($schedule->departure_time, 0, 5),
                'arrival_time'       => substr($schedule->arrival_time, 0, 5),
                'arrival_day_offset' => $schedule->arrival_day_offset,
                'duration_label'     => $schedule->formatted_duration,
                'duration_minutes'   => $schedule->duration_minutes,
                'origin_city'        => $origin->name,
                'destination_city'   => $destination->name,
                'operate_days'       => $schedule->operate_days,
                'notes'              => $schedule->notes,
            ],
            'travelDate'      => $travelDate->format('Y-m-d'),
            'travelDateLabel' => $travelDate->locale('id')->translatedFormat('l, d F Y'),
            'passengers'      => $passengers,
            'availableSeats'  => $availableSeats,
            'facilities'      => $facilities,
            'boardingPoints'  => $boardingPoints,
            'dropPoints'      => $dropPoints,
            'priceInfo'       => $priceInfo,
            'poName'          => $poName,
            'poWhatsapp'      => config('sipetik.po.whatsapp'),
            'meta'            => [
                'title'       => $seoTitle,
                'description' => "Detail jadwal bus {$poName} rute {$origin->name} ke {$destination->name}. "
                    . "Berangkat {$schedule->formatted_departure_time}, tiba {$schedule->formatted_arrival_time}. "
                    . "Harga mulai {$priceInfo['base_formatted']}.",
            ],
        ]);
    }
}
