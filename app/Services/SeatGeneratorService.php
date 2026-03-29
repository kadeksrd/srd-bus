<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\Seat;
use Illuminate\Support\Collection;

/**
 * Generates seat records for a given schedule + travel date
 * based on the bus type layout config.
 *
 * Indonesian bus layout conventions:
 *  - Executive  : 2-2 layout (cols A,B | aisle | C,D)
 *  - Sleeper    : 1-1 layout (col A upper/lower | aisle | col B upper/lower)
 *  - Suite Combi: front rows sleeper, back rows executive
 *  - Family     : left side sleeper, right side 2-2 seats
 *  - Double Decker: floor 1 = front sleeper + back executive, floor 2 = full executive
 */
class SeatGeneratorService
{
    public function generateForDate(Schedule $schedule, string $date): Collection
    {
        // Check if already generated
        $existing = Seat::where('schedule_id', $schedule->id)
            ->where('travel_date', $date)
            ->exists();

        if ($existing) {
            return Seat::where('schedule_id', $schedule->id)
                ->where('travel_date', $date)
                ->get();
        }

        $schedule->load('bus.busType');
        $busClass = $schedule->bus->busType->class;
        $basePrice = $schedule->base_price;

        $seats = match($busClass) {
            'sleeper'     => $this->buildSleeper($schedule, $date, $basePrice),
            'executive'   => $this->buildExecutive($schedule, $date, $basePrice),
            'business'    => $this->buildBusiness($schedule, $date, $basePrice),
            'economy'     => $this->buildEconomy($schedule, $date, $basePrice),
            'suite_combi' => $this->buildSuiteCombi($schedule, $date, $basePrice),
            'family'      => $this->buildFamily($schedule, $date, $basePrice),
            default       => $this->buildExecutive($schedule, $date, $basePrice),
        };

        // Check if double deck
        if ($schedule->bus->busType->is_double_deck) {
            $seats = $this->buildDoubleDecker($schedule, $date, $basePrice);
        }

        Seat::insert($seats->toArray());

        return Seat::where('schedule_id', $schedule->id)
            ->where('travel_date', $date)
            ->get();
    }

    // ─────────────────────────────────────────────────────────────
    // EXECUTIVE: 2-2 layout, cols A,B | aisle | C,D
    // ─────────────────────────────────────────────────────────────
    private function buildExecutive(Schedule $s, string $date, int $price): Collection
    {
        $seats = collect();
        $rows  = 12; // 12 baris × 4 kursi = 48 kursi

        for ($row = 1; $row <= $rows; $row++) {
            foreach (['A', 'B', 'C', 'D'] as $col) {
                $seats->push($this->makeSeat($s, $date, 1, $row, $col, 'seat', 'none', $price));
            }
        }
        return $seats;
    }

    // ─────────────────────────────────────────────────────────────
    // BISNIS: sama dengan executive tapi harga lebih murah
    // ─────────────────────────────────────────────────────────────
    private function buildBusiness(Schedule $s, string $date, int $price): Collection
    {
        return $this->buildExecutive($s, $date, $price);
    }

    // ─────────────────────────────────────────────────────────────
    // EKONOMI: 2-3 layout
    // ─────────────────────────────────────────────────────────────
    private function buildEconomy(Schedule $s, string $date, int $price): Collection
    {
        $seats = collect();
        $rows  = 14;

        for ($row = 1; $row <= $rows; $row++) {
            foreach (['A', 'B', 'C', 'D', 'E'] as $col) {
                $seats->push($this->makeSeat($s, $date, 1, $row, $col, 'seat', 'none', $price));
            }
        }
        return $seats;
    }

    // ─────────────────────────────────────────────────────────────
    // SLEEPER: 1-1 layout, kiri = A (upper+lower), kanan = B (upper+lower)
    // Total: rows × 4 beds
    // ─────────────────────────────────────────────────────────────
    private function buildSleeper(Schedule $s, string $date, int $price): Collection
    {
        $seats = collect();
        $rows  = 9; // 9 baris × 4 bed = 36 bed

        $upperPrice = (int) ($price * 1.1); // Upper sedikit lebih mahal
        $lowerPrice = $price;

        for ($row = 1; $row <= $rows; $row++) {
            // Kiri atas
            $seats->push($this->makeSeat($s, $date, 1, $row, 'AL', 'bed', 'upper', $upperPrice));
            // Kiri bawah
            $seats->push($this->makeSeat($s, $date, 1, $row, 'BL', 'bed', 'lower', $lowerPrice));
            // Kanan atas
            $seats->push($this->makeSeat($s, $date, 1, $row, 'AR', 'bed', 'upper', $upperPrice));
            // Kanan bawah
            $seats->push($this->makeSeat($s, $date, 1, $row, 'BR', 'bed', 'lower', $lowerPrice));
        }
        return $seats;
    }

    // ─────────────────────────────────────────────────────────────
    // SUITE COMBI: 4 baris depan = sleeper, 8 baris belakang = executive
    // ─────────────────────────────────────────────────────────────
    private function buildSuiteCombi(Schedule $s, string $date, int $price): Collection
    {
        $seats      = collect();
        $sleeperRows = 4;
        $execRows    = 8;
        $sleeperPrice = (int) ($price * 1.2);

        // Bagian depan: sleeper
        for ($row = 1; $row <= $sleeperRows; $row++) {
            $seats->push($this->makeSeat($s, $date, 1, $row, 'AL', 'bed', 'upper', $sleeperPrice));
            $seats->push($this->makeSeat($s, $date, 1, $row, 'BL', 'bed', 'lower', $sleeperPrice));
            $seats->push($this->makeSeat($s, $date, 1, $row, 'AR', 'bed', 'upper', $sleeperPrice));
            $seats->push($this->makeSeat($s, $date, 1, $row, 'BR', 'bed', 'lower', $sleeperPrice));
        }

        // Bagian belakang: executive 2-2
        for ($row = $sleeperRows + 1; $row <= $sleeperRows + $execRows; $row++) {
            foreach (['A', 'B', 'C', 'D'] as $col) {
                $seats->push($this->makeSeat($s, $date, 1, $row, $col, 'seat', 'none', $price));
            }
        }
        return $seats;
    }

    // ─────────────────────────────────────────────────────────────
    // FAMILY: kiri = sleeper 1 kolom, kanan = 2 kursi executive
    // ─────────────────────────────────────────────────────────────
    private function buildFamily(Schedule $s, string $date, int $price): Collection
    {
        $seats = collect();
        $rows  = 10;
        $sleeperPrice = (int) ($price * 1.15);

        for ($row = 1; $row <= $rows; $row++) {
            // Kiri: sleeper upper + lower
            $seats->push($this->makeSeat($s, $date, 1, $row, 'AL', 'bed', 'upper', $sleeperPrice));
            $seats->push($this->makeSeat($s, $date, 1, $row, 'BL', 'bed', 'lower', $sleeperPrice));
            // Kanan: 2 kursi executive
            $seats->push($this->makeSeat($s, $date, 1, $row, 'C', 'seat', 'none', $price));
            $seats->push($this->makeSeat($s, $date, 1, $row, 'D', 'seat', 'none', $price));
        }
        return $seats;
    }

    // ─────────────────────────────────────────────────────────────
    // DOUBLE DECKER
    // Lantai 1: 2 baris sleeper (depan) + 12 baris executive (belakang)
    // Lantai 2: 14 baris full executive
    // ─────────────────────────────────────────────────────────────
    private function buildDoubleDecker(Schedule $s, string $date, int $price): Collection
    {
        $seats = collect();
        $sleeperPrice = (int) ($price * 1.3);
        $upperFloorPrice = (int) ($price * 1.15); // Lantai atas sedikit lebih mahal (view)

        // ── LANTAI 1 ──────────────────────────────────────────
        // Baris 1-2: Sleeper (4 bed per baris)
        for ($row = 1; $row <= 2; $row++) {
            $seats->push($this->makeSeat($s, $date, 1, $row, 'AL', 'bed', 'upper', $sleeperPrice));
            $seats->push($this->makeSeat($s, $date, 1, $row, 'BL', 'bed', 'lower', $sleeperPrice));
            $seats->push($this->makeSeat($s, $date, 1, $row, 'AR', 'bed', 'upper', $sleeperPrice));
            $seats->push($this->makeSeat($s, $date, 1, $row, 'BR', 'bed', 'lower', $sleeperPrice));
        }

        // Baris 3-14: Executive 2-2
        for ($row = 3; $row <= 14; $row++) {
            foreach (['A', 'B', 'C', 'D'] as $col) {
                $seats->push($this->makeSeat($s, $date, 1, $row, $col, 'seat', 'none', $price));
            }
        }

        // ── LANTAI 2 ──────────────────────────────────────────
        // Baris 1-14: Full executive 2-2
        for ($row = 1; $row <= 14; $row++) {
            foreach (['A', 'B', 'C', 'D'] as $col) {
                $seats->push($this->makeSeat($s, $date, 2, $row, $col, 'seat', 'none', $upperFloorPrice));
            }
        }

        return $seats;
    }

    // ─────────────────────────────────────────────────────────────
    // Helper: buat array data satu kursi
    // ─────────────────────────────────────────────────────────────
    private function makeSeat(
        Schedule $s,
        string   $date,
        int      $floor,
        int      $row,
        string   $col,
        string   $type,
        string   $position,
        int      $price
    ): array {
        // Generate seat_number label
        $seatNumber = $this->makeSeatNumber($floor, $row, $col, $type, $position);

        return [
            'schedule_id'    => $s->id,
            'travel_date'    => $date,
            'floor'          => $floor,
            'row'            => $row,
            'column'         => $col,
            'seat_number'    => $seatNumber,
            'type'           => $type,
            'position'       => $position,
            'is_ladies'      => false,
            'price'          => $price,
            'status'         => 'available',
            'held_by_user_id'=> null,
            'held_by_session'=> null,
            'held_until'     => null,
            'booking_id'     => null,
            'created_at'     => now(),
            'updated_at'     => now(),
        ];
    }

    private function makeSeatNumber(int $floor, int $row, string $col, string $type, string $position): string
    {
        $prefix = $floor > 1 ? "L{$floor}-" : '';

        if ($type === 'bed') {
            // Contoh: 1-AL-U (baris 1, kiri atas) atau 1-AR-L (baris 1, kanan bawah)
            $posLabel = $position === 'upper' ? 'U' : 'L';
            return "{$prefix}{$row}{$col}{$posLabel}";
        }

        // Seat biasa: 1A, 2B, dll
        return "{$prefix}{$row}{$col}";
    }
}
