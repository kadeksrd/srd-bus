<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Seat;
use App\Enums\BookingStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireBookings extends Command
{
    protected $signature   = 'bookings:expire';
    protected $description = 'Expire pending bookings whose payment window has passed';

    public function handle(): int
    {
        $expired = Booking::where('status', BookingStatus::Pending)
            ->where('expires_at', '<', now())
            ->get();

        $count = 0;

        foreach ($expired as $booking) {
            DB::transaction(function () use ($booking, &$count) {
                // Release seats
                Seat::where('schedule_id', $booking->schedule_id)
                    ->where('travel_date', $booking->travel_date)
                    ->whereIn('seat_number', $booking->seat_numbers)
                    ->where('status', '!=', 'booked')
                    ->update([
                        'status'          => 'available',
                        'held_by_user_id' => null,
                        'held_by_session' => null,
                        'held_until'      => null,
                        'booking_id'      => null,
                    ]);

                $booking->update(['status' => BookingStatus::Expired]);
                $count++;
            });
        }

        $this->info("✓ {$count} booking(s) expired and seats released.");
        return self::SUCCESS;
    }
}
