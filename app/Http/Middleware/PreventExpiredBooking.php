<?php

namespace App\Http\Middleware;

use App\Models\Ticket;
use App\Enums\TicketStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Prevents access to checkout/payment for expired or cancelled tickets.
 */
class PreventExpiredTicket
{
    public function handle(Request $request, Closure $next): Response
    {
        $ticket = $request->route('ticket');

        if (!$ticket instanceof Ticket) {
            $ticket = Ticket::where('code', $request->route('ticket'))->first();
        }

        if (!$ticket) {
            return redirect()->route('home')->with('error', 'Ticket tidak ditemukan.');
        }

        // Mark as expired if overdue
        if ($ticket->status === TicketStatus::Pending && $ticket->expires_at->isPast()) {
            $ticket->markAsExpired();
        }

        if (in_array($ticket->status, [TicketStatus::Expired, TicketStatus::Cancelled])) {
            return redirect()->route('home')
                ->with('error', 'Ticket ini sudah kadaluarsa atau dibatalkan. Silakan buat pemesanan baru.');
        }

        return $next($request);
    }
}
