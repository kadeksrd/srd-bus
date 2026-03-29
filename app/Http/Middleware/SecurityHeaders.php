<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!method_exists($response, 'header')) {
            return $response;
        }

        $response->header('X-Frame-Options', 'SAMEORIGIN');
        $response->header('X-Content-Type-Options', 'nosniff');
        $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->header('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self), payment=(self)');
        $response->header('X-XSS-Protection', '1; mode=block');

        if (app()->environment('production')) {
            $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        $midtransJs = app()->environment('production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' {$midtransJs} https://www.googletagmanager.com https://connect.facebook.net https://analytics.tiktok.com 'unsafe-inline'",
            "style-src 'self' https://fonts.googleapis.com 'unsafe-inline'",
            "font-src 'self' https://fonts.gstatic.com",
            "img-src 'self' data: https://www.facebook.com https://www.google-analytics.com",
            "connect-src 'self' https://www.google-analytics.com https://analytics.google.com",
            "frame-src 'self' {$midtransJs}",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);

        $response->header('Content-Security-Policy', $csp);

        return $response;
    }
}
