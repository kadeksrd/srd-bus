<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

/*
|--------------------------------------------------------------------------
| SRD Bus Scheduled Tasks
|--------------------------------------------------------------------------
*/

// Expire unpaid bookings every 5 minutes
Schedule::command('bookings:expire')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->runInBackground();

// Release expired seat holds every 2 minutes
Schedule::call(function () {
    \App\Models\Seat::where('status', 'held')
        ->where('held_until', '<', now())
        ->update([
            'status'          => 'available',
            'held_by_user_id' => null,
            'held_by_session' => null,
            'held_until'      => null,
        ]);
})->everyTwoMinutes()->name('release-seat-holds')->withoutOverlapping();
