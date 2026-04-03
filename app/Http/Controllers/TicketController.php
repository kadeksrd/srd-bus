<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TicketController extends Controller
{
    /**
     * Display a listing of the tickets.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('Ticket/Index', [
            'tickets' => $request->user()->tickets()
                ->with(['schedule.route.originCity', 'schedule.route.destinationCity', 'schedule.bus'])
                ->latest()
                ->get(),
        ]);
    }

    /**
     * Display the specified ticket.
     */
    public function show(Ticket $ticket): Response
    {
        $ticket->load(['schedule.route.originCity', 'schedule.route.destinationCity', 'schedule.bus']);

        return Inertia::render('Ticket/Show', [
            'ticket' => $ticket,
        ]);
    }

    /**
     * Cancel the specified ticket.
     */
    public function cancel(Ticket $ticket)
    {
        $ticket->markAsCancelled('Dibatalkan oleh penumpang');

        return back()->with('status', 'Pemesanan berhasil dibatalkan.');
    }
}
