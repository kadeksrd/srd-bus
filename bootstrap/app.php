<?php

use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SanitizeInput;
use App\Http\Middleware\BookingOwner;
use App\Http\Middleware\PreventExpiredBooking;
use App\Http\Middleware\WebhookVerification;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // ── Global web middleware ───────────────────────────────
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
            SecurityHeaders::class,
            SanitizeInput::class,
        ]);

        // ── Named middleware aliases ────────────────────────────
        $middleware->alias([
            'booking.owner'   => BookingOwner::class,
            'booking.valid'   => PreventExpiredBooking::class,
            'webhook.verify'  => WebhookVerification::class,
        ]);

        // ── Throttle rates ─────────────────────────────────────
        $middleware->throttleApi('60,1');  // 60 req/min for API

        // ── CSRF exceptions (webhooks) ─────────────────────────
        $middleware->validateCsrfTokens(except: [
            'webhook/payment/*',
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {

        // Return JSON for API routes on validation errors
        $exceptions->shouldRenderJsonWhen(
            fn ($request) => $request->expectsJson()
        );

    })
    ->create();
