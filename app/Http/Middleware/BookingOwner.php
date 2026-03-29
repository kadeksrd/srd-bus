<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BookingOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $booking = $request->route('booking');

        if (!$booking instanceof Booking) {
            $booking = Booking::where('code', $request->route('booking'))->first();
        }

        if (!$booking) {
            abort(404);
        }

        // Allow if booking has no user (guest checkout) or belongs to auth user
        if ($booking->user_id && $booking->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke booking ini.');
        }

        return $next($request);
    }
}
