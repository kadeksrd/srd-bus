<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\Seat;
use Illuminate\Support\Collection;

/**
 * SeatLayoutService
 *
 * Generates seat layouts for Indonesian PO Bus types.
 * Handles: Sleeper, Executive, Suite Combi, Family, Double Decker
 *
 * Layout config format returned to frontend:
 * [
 *   'floors' => [
 *     1 => ['label' => 'Lantai 1', 'sections' => [...]]
 *     2 => ['label' => 'Lantai 2', 'sections' => [...]]
 *   ]
 * ]
 *
 * Each section:
 * [
 *   'type'    => 'sleeper' | 'seat',
 *   'label'   => 'Kasur' | 'Kursi Executive',
 *   'columns' => ['left' => [...cols], 'right' => [...cols]],
 *   'rows'    => [...]
 * ]
 */
class SeatLayoutService
{
    /**
     * Generate seats in DB for a schedule on a specific date.
     * Called lazily when user first opens seat selection.
     */
    public function generateSeats(Schedule $schedule, string $travelDate): void
    {
        // Check if already generated
        $existing = Seat::where('schedule_id', $schedule->id)
            ->where('travel_date', $travelDate)
            ->exists();

        if ($existing) return;

        $busType  = $schedule->bus->busType->class;
        $config   = $schedule->bus->busType->layout_config ?? [];
        $basePrice = $schedule->base_price;

        $seats = match($busType) {
            'sleeper'     => $this->buildSleeperLayout($basePrice),
            'executive'   => $this->buildExecutiveLayout($basePrice),
            'suite_combi' => $this->buildSuiteCombiLayout($basePrice),
            'family'      => $this->buildFamilyLayout($basePrice),
            default       => $this->buildExecutiveLayout($basePrice),
        };

        // Check if double deck
        $isDoubleDeck = $schedule->bus->busType->is_double_deck ?? false;
        if ($isDoubleDeck) {
            $seats = $this->buildDoubleDeckLayout($basePrice);
        }

        // Bulk insert
        $rows = [];
        foreach ($seats as $seat) {
            $rows[] = array_merge($seat, [
                'schedule_id' => $schedule->id,
                'travel_date' => $travelDate,
                'status'      => 'available',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        // Insert in chunks to avoid query limit
        foreach (array_chunk($rows, 100) as $chunk) {
            Seat::insert($chunk);
        }
    }

    /**
     * Get seats grouped by floor then row for frontend rendering.
     */
    public function getSeatsForFrontend(Schedule $schedule, string $travelDate): array
    {
        $this->generateSeats($schedule, $travelDate);

        // Release expired holds first
        Seat::where('schedule_id', $schedule->id)
            ->where('travel_date', $travelDate)
            ->where('status', 'held')
            ->where('held_until', '<', now())
            ->update(['status' => 'available', 'held_until' => null]);

        $seats = Seat::where('schedule_id', $schedule->id)
            ->where('travel_date', $travelDate)
            ->orderBy('floor')
            ->orderBy('row_number')
            ->orderBy('column_label')
            ->get();

        // Group: floor → row → seats
        $floors = [];
        foreach ($seats as $seat) {
            $floors[$seat->floor][$seat->row_number][] = [
                'id'          => $seat->id,
                'seat_number' => $seat->seat_number,
                'floor'       => $seat->floor,
                'row'         => $seat->row_number,
                'col'         => $seat->column_label,
                'type'        => $seat->type,           // seat | bed
                'position'    => $seat->position,       // upper | lower | none
                'status'      => $seat->isOccupied() ? 'booked'
                                 : ($seat->status === 'ladies' ? 'ladies' : 'available'),
                'price'       => $seat->price,
                'price_formatted' => 'Rp ' . number_format($seat->price, 0, ',', '.'),
            ];
        }

        return $floors;
    }

    // ─────────────────────────────────────────────────────────
    // LAYOUT BUILDERS
    // ─────────────────────────────────────────────────────────

    /**
     * SLEEPER BUS
     * Layout: 2 columns of beds (left 2 beds wide, right 2 beds wide)
     * Each column pair = upper + lower bed side by side
     * Cols: A(upper-left) B(lower-left) | AISLE | C(upper-right) D(lower-right)
     * Rows: 1-10 (20 bed pairs = 40 bed positions)
     */
    private function buildSleeperLayout(int $basePrice): array
    {
        $seats = [];
        $cols  = ['A' => 'upper', 'B' => 'lower', 'C' => 'upper', 'D' => 'lower'];

        for ($row = 1; $row <= 10; $row++) {
            foreach ($cols as $col => $position) {
                $seats[] = [
                    'floor'        => 1,
                    'row_number'   => $row,
                    'column_label' => $col,
                    'seat_number'  => $row . $col,
                    'type'         => 'bed',
                    'position'     => $position,
                    'price'        => $basePrice,
                    'booking_id'   => null,
                    'held_until'   => null,
                ];
            }
        }

        return $seats;
    }

    /**
     * EXECUTIVE BUS
     * Layout: 2-2 standard seats
     * Cols: A B | AISLE | C D
     * Rows: 1-13 (52 seats)
     */
    private function buildExecutiveLayout(int $basePrice): array
    {
        $seats = [];
        $cols  = ['A', 'B', 'C', 'D'];

        for ($row = 1; $row <= 13; $row++) {
            foreach ($cols as $col) {
                $seats[] = [
                    'floor'        => 1,
                    'row_number'   => $row,
                    'column_label' => $col,
                    'seat_number'  => $row . $col,
                    'type'         => 'seat',
                    'position'     => 'none',
                    'price'        => $basePrice,
                    'booking_id'   => null,
                    'held_until'   => null,
                ];
            }
        }

        return $seats;
    }

    /**
     * SUITE COMBI
     * Front rows 1-5: sleeper beds (A=upper-left, B=lower-left, C=upper-right, D=lower-right)
     * Back rows 6-13: executive seats (A B | C D)
     */
    private function buildSuiteCombiLayout(int $basePrice): array
    {
        $seats    = [];
        $bedPrice = (int) ($basePrice * 1.3); // beds cost more

        // Front: sleeper section (rows 1-5)
        $bedCols = ['A' => 'upper', 'B' => 'lower', 'C' => 'upper', 'D' => 'lower'];
        for ($row = 1; $row <= 5; $row++) {
            foreach ($bedCols as $col => $position) {
                $seats[] = [
                    'floor'        => 1,
                    'row_number'   => $row,
                    'column_label' => $col,
                    'seat_number'  => $row . $col,
                    'type'         => 'bed',
                    'position'     => $position,
                    'price'        => $bedPrice,
                    'booking_id'   => null,
                    'held_until'   => null,
                ];
            }
        }

        // Back: executive seats (rows 6-13)
        for ($row = 6; $row <= 13; $row++) {
            foreach (['A', 'B', 'C', 'D'] as $col) {
                $seats[] = [
                    'floor'        => 1,
                    'row_number'   => $row,
                    'column_label' => $col,
                    'seat_number'  => $row . $col,
                    'type'         => 'seat',
                    'position'     => 'none',
                    'price'        => $basePrice,
                    'booking_id'   => null,
                    'held_until'   => null,
                ];
            }
        }

        return $seats;
    }

    /**
     * FAMILY BUS
     * Left column: single sleeper beds (A=upper, B=lower)
     * Right columns: 2 executive seats (C D)
     */
    private function buildFamilyLayout(int $basePrice): array
    {
        $seats    = [];
        $bedPrice = (int) ($basePrice * 1.2);

        for ($row = 1; $row <= 12; $row++) {
            // Left: bed pair
            foreach (['A' => 'upper', 'B' => 'lower'] as $col => $pos) {
                $seats[] = [
                    'floor'        => 1,
                    'row_number'   => $row,
                    'column_label' => $col,
                    'seat_number'  => $row . $col,
                    'type'         => 'bed',
                    'position'     => $pos,
                    'price'        => $bedPrice,
                    'booking_id'   => null,
                    'held_until'   => null,
                ];
            }
            // Right: 2 seats
            foreach (['C', 'D'] as $col) {
                $seats[] = [
                    'floor'        => 1,
                    'row_number'   => $row,
                    'column_label' => $col,
                    'seat_number'  => $row . $col,
                    'type'         => 'seat',
                    'position'     => 'none',
                    'price'        => $basePrice,
                    'booking_id'   => null,
                    'held_until'   => null,
                ];
            }
        }

        return $seats;
    }

    /**
     * DOUBLE DECKER
     *
     * FLOOR 1 (Lantai 1):
     *   Front rows 1-2: 2 sleeper beds each side (A=upper-left, B=lower-left, C=upper-right, D=lower-right)
     *   Back rows 3-8:  executive 2-2 seats (A B | C D) — 6 rows = 24 seats
     *   Total floor 1: 8 beds + 24 seats = 32
     *
     * FLOOR 2 (Lantai 2):
     *   Full executive 2-2 seats, rows 1-12 = 48 seats
     */
    private function buildDoubleDeckLayout(int $basePrice): array
    {
        $seats    = [];
        $bedPrice = (int) ($basePrice * 1.4); // premium beds

        // ── FLOOR 1 ────────────────────────────────────────
        // Sleeper front: rows 1-2
        $bedCols = ['A' => 'upper', 'B' => 'lower', 'C' => 'upper', 'D' => 'lower'];
        for ($row = 1; $row <= 2; $row++) {
            foreach ($bedCols as $col => $position) {
                $seats[] = [
                    'floor'        => 1,
                    'row_number'   => $row,
                    'column_label' => $col,
                    'seat_number'  => '1-' . $row . $col,
                    'type'         => 'bed',
                    'position'     => $position,
                    'price'        => $bedPrice,
                    'booking_id'   => null,
                    'held_until'   => null,
                ];
            }
        }

        // Executive back: rows 3-8
        for ($row = 3; $row <= 8; $row++) {
            foreach (['A', 'B', 'C', 'D'] as $col) {
                $seats[] = [
                    'floor'        => 1,
                    'row_number'   => $row,
                    'column_label' => $col,
                    'seat_number'  => '1-' . $row . $col,
                    'type'         => 'seat',
                    'position'     => 'none',
                    'price'        => $basePrice,
                    'booking_id'   => null,
                    'held_until'   => null,
                ];
            }
        }

        // ── FLOOR 2 ────────────────────────────────────────
        for ($row = 1; $row <= 12; $row++) {
            foreach (['A', 'B', 'C', 'D'] as $col) {
                $seats[] = [
                    'floor'        => 2,
                    'row_number'   => $row,
                    'column_label' => $col,
                    'seat_number'  => '2-' . $row . $col,
                    'type'         => 'seat',
                    'position'     => 'none',
                    'price'        => $basePrice,
                    'booking_id'   => null,
                    'held_until'   => null,
                ];
            }
        }

        return $seats;
    }

    /**
     * Hold seats temporarily during checkout (10 min)
     */
    public function holdSeats(int $scheduleId, string $travelDate, array $seatNumbers, int $userId): bool
    {
        $expiry = now()->addMinutes(10);

        $updated = Seat::where('schedule_id', $scheduleId)
            ->where('travel_date', $travelDate)
            ->whereIn('seat_number', $seatNumbers)
            ->where(function ($q) {
                $q->where('status', 'available')
                  ->orWhere('status', 'ladies')
                  ->orWhere(function ($q2) {
                      $q2->where('status', 'held')
                         ->where('held_until', '<', now());
                  });
            })
            ->update([
                'status'     => 'held',
                'held_until' => $expiry,
                'updated_at' => now(),
            ]);

        return $updated === count($seatNumbers);
    }

    /**
     * Confirm seats as booked after payment
     */
    public function confirmSeats(int $scheduleId, string $travelDate, array $seatNumbers, int $bookingId): void
    {
        Seat::where('schedule_id', $scheduleId)
            ->where('travel_date', $travelDate)
            ->whereIn('seat_number', $seatNumbers)
            ->update([
                'status'     => 'booked',
                'booking_id' => $bookingId,
                'held_until' => null,
            ]);
    }

    /**
     * Release seats back to available (on cancel/expire)
     */
    public function releaseSeats(int $scheduleId, string $travelDate, array $seatNumbers): void
    {
        Seat::where('schedule_id', $scheduleId)
            ->where('travel_date', $travelDate)
            ->whereIn('seat_number', $seatNumbers)
            ->update([
                'status'     => 'available',
                'booking_id' => null,
                'held_until' => null,
            ]);
    }
}
