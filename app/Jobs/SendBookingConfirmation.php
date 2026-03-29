<?php

namespace App\Jobs;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendBookingConfirmation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 30;

    public function __construct(public Booking $booking) {}

    public function handle(): void
    {
        $this->booking->load(['schedule.route', 'passengers', 'boardingPoint', 'dropPoint']);

        try {
            // Send email confirmation
            Mail::send(
                'emails.booking-confirmation',
                ['booking' => $this->booking],
                function ($mail) {
                    $mail->to($this->booking->contact_email, $this->booking->contact_name)
                        ->subject('✅ Tiket ' . config('sipetik.po.name') . ' Berhasil — ' . $this->booking->code);
                }
            );

            Log::info('Booking confirmation email sent', ['code' => $this->booking->code]);

        } catch (\Throwable $e) {
            Log::error('Failed to send booking confirmation', [
                'code'  => $this->booking->code,
                'error' => $e->getMessage(),
            ]);
            throw $e; // Let the queue retry
        }
    }
}
