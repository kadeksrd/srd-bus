<?php

namespace App\Providers;

use App\Services\Payment\PaymentGatewayManager;
use App\Services\Payment\MidtransService;
use App\Services\Payment\XenditService;
use App\Services\Payment\DokuService;
use App\Services\SeatGeneratorService;
use App\Services\BookingService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Payment gateway manager — singleton so cache is shared per-request
        $this->app->singleton(PaymentGatewayManager::class);

        // Individual gateway services — not singletons (they read config fresh each time)
        $this->app->bind(MidtransService::class);
        $this->app->bind(XenditService::class);
        $this->app->bind(DokuService::class);

        // Business services
        $this->app->bind(SeatGeneratorService::class);
        $this->app->bind(BookingService::class);
    }

    public function boot(): void
    {
        // Force HTTPS in production
        if ($this->app->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Indonesian locale for Carbon
        \Carbon\Carbon::setLocale('id');
    }
}
