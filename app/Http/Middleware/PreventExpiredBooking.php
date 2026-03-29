<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use App\Enums\BookingStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Prevents access to checkout/payment for expired or cancelled bookings.
 */
class PreventExpiredBooking
{
    public function handle(Request $request, Closure $next): Response
    {
        $booking = $request->route('booking');

        if (!$booking instanceof Booking) {
            $booking = Booking::where('code', $request->route('booking'))->first();
        }

        if (!$booking) {
            return redirect()->route('home')->with('error', 'Booking tidak ditemukan.');
        }

        // Mark as expired if overdue
        if ($booking->status === BookingStatus::Pending && $booking->expires_at->isPast()) {
            $booking->markAsExpired();
        }

        if (in_array($booking->status, [BookingStatus::Expired, BookingStatus::Cancelled])) {
            return redirect()->route('home')
                ->with('error', 'Booking ini sudah kadaluarsa atau dibatalkan. Silakan buat pemesanan baru.');
        }

        return $next($request);
    }
}
