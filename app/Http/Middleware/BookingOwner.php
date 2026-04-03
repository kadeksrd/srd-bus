<?php

namespace App\Http\Middleware;

use App\Models\Ticket;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TicketOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $ticket = $request->route('ticket');

        if (!$ticket instanceof Ticket) {
            $ticket = Ticket::where('code', $request->route('ticket'))->first();
        }

        if (!$ticket) {
            abort(404);
        }

        // Allow if ticket has no user (guest checkout) or belongs to auth user
        if ($ticket->user_id && $ticket->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke ticket ini.');
        }

        return $next($request);
    }
}
