<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Po;
use App\Models\BusType;
use App\Models\Bus;
use App\Models\Stop;
use App\Models\Route;
use App\Models\RouteStop;
use App\Models\Schedule;
use App\Models\SchedulePrice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AkapTicketSeeder extends Seeder
{
    public function run(): void
    {
        // 1. CITIES
        $jkt = City::updateOrCreate(['slug' => 'jakarta'], ['name' => 'Jakarta']);
        $slo = City::updateOrCreate(['slug' => 'solo'], ['name' => 'Solo']);
        $sby = City::updateOrCreate(['slug' => 'surabaya'], ['name' => 'Surabaya']);

        // 2. PO BUS
        $po = Po::updateOrCreate(['slug' => 'srd-trans'], [
            'name' => 'SRD Trans (Luxury AKAP)',
            'code' => 'SRDT',
            'phone' => '08123456789',
            'email' => 'contact@srdtrans.com',
            'is_active' => true,
        ]);

        // 3. BUS TYPE
        $type = BusType::updateOrCreate(['slug' => 'executive-2-2'], [
            'name' => 'Executive 2-2',
            'class' => 'executive',
            'total_seats' => 32,
            'rows' => 8,
            'cols' => 4,
            'layout_config' => [
                'decks' => 1,
                'layout' => '2-2',
                'seats' => [] // simplicity for seeder
            ],
            'is_active' => true,
        ]);

        // 4. BUS
        $bus = Bus::updateOrCreate(['number_plate' => 'B 7001 SRD'], [
            'po_id' => $po->id,
            'bus_type_id' => $type->id,
            'name' => 'SRD-01 (Cepat)',
            'total_seats' => 32,
            'brand' => 'Mercedes-Benz',
            'model' => 'OH 1626 L',
            'status' => 'active',
        ]);

        // 5. STOPS
        $stopJkt = Stop::updateOrCreate(['slug' => 'terminal-pulogebang'], [
            'name' => 'Terminal Pulogebang',
            'city_id' => $jkt->id,
            'type' => 'terminal',
            'address' => 'Pulo Gebang, Cakung, Jakarta Timur',
            'short_name' => 'Pulo Gebang',
        ]);

        $stopBekasi = Stop::updateOrCreate(['slug' => 'agen-bekasi-timur'], [
            'name' => 'Agen Bekasi Timur',
            'city_id' => $jkt->id,
            'type' => 'agent',
            'address' => 'Jl. Joyo Martono, Bekasi Timur',
            'short_name' => 'Bekasi Timur',
        ]);

        $stopSolo = Stop::updateOrCreate(['slug' => 'terminal-tirtonadi'], [
            'name' => 'Terminal Tirtonadi',
            'city_id' => $slo->id,
            'type' => 'terminal',
            'address' => 'Jl. Gajah Mada No.1, Solo',
            'short_name' => 'Tirtonadi',
        ]);

        $stopSby = Stop::updateOrCreate(['slug' => 'terminal-bungurasih'], [
            'name' => 'Terminal Bungurasih',
            'city_id' => $sby->id,
            'type' => 'terminal',
            'address' => 'Kasihan, Kedungrejo, Sidoarjo (Surabaya)',
            'short_name' => 'Bungurasih',
        ]);

        // 6. ROUTE
        $route = Route::updateOrCreate(['slug' => 'jakarta-surabaya-akap'], [
            'po_id' => $po->id,
            'origin_city_id' => $jkt->id,
            'destination_city_id' => $sby->id,
            'name' => 'Jakarta - Surabaya (Lintas Solo)',
            'duration_minutes' => 750, // 12.5 jam
            'is_active' => true,
        ]);

        // 7. ROUTE STOPS (Sequence)
        $stops = [
            ['stop_id' => $stopJkt->id, 'order' => 1, 'is_boarding' => true, 'is_dropoff' => false],
            ['stop_id' => $stopBekasi->id, 'order' => 2, 'is_boarding' => true, 'is_dropoff' => false],
            ['stop_id' => $stopSolo->id, 'order' => 3, 'is_boarding' => true, 'is_dropoff' => true],
            ['stop_id' => $stopSby->id, 'order' => 4, 'is_boarding' => false, 'is_dropoff' => true],
        ];

        foreach ($stops as $s) {
            RouteStop::updateOrCreate([
                'route_id' => $route->id,
                'stop_id' => $s['stop_id'],
            ], [
                'stop_order' => $s['order'],
                'is_boarding' => $s['is_boarding'],
                'is_dropoff' => $s['is_dropoff'],
            ]);
        }

        // 8. SCHEDULE
        $schedule = Schedule::updateOrCreate(['slug' => 'srd-jkt-sby-executive-night'], [
            'route_id' => $route->id,
            'bus_id' => $bus->id,
            'po_id' => $po->id,
            'departure_time' => '17:00:00',
            'arrival_time' => '05:30:00',
            'arrival_day_offset' => 1,
            'duration_minutes' => 750,
            'base_price' => 350000,
            'total_seats' => 32,
            'available_seats' => 32,
            'is_active' => true,
        ]);

        // 9. SCHEDULE PRICES (Segment Matrix)
        $prices = [
            // Jkt -> Solo
            ['origin' => $stopJkt->id, 'dest' => $stopSolo->id, 'price' => 250000],
            // Jkt -> Sby
            ['origin' => $stopJkt->id, 'dest' => $stopSby->id, 'price' => 350000],
            // Bekasi -> Solo
            ['origin' => $stopBekasi->id, 'dest' => $stopSolo->id, 'price' => 240000],
            // Bekasi -> Sby
            ['origin' => $stopBekasi->id, 'dest' => $stopSby->id, 'price' => 340000],
            // Solo -> Sby
            ['origin' => $stopSolo->id, 'dest' => $stopSby->id, 'price' => 150000],
        ];

        foreach ($prices as $p) {
            SchedulePrice::updateOrCreate([
                'schedule_id' => $schedule->id,
                'origin_stop_id' => $p['origin'],
                'destination_stop_id' => $p['dest'],
            ], [
                'price' => $p['price'],
            ]);
        }
    }
}
