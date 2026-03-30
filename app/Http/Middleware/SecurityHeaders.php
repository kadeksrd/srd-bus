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
    
    // Script: Sudah oke
    "script-src 'self' 'unsafe-inline' 'unsafe-eval' http://localhost:5173 http://127.0.0.1:5173 http://[::1]:5173 {$midtransJs} https://www.googletagmanager.com https://connect.facebook.net https://analytics.tiktok.com",            
    
    // Style: Hapus unsafe-eval (tidak valid di style), pastikan localhost & 127.0.0.1 ada
    "style-src 'self' 'unsafe-inline' http://localhost:5173 http://127.0.0.1:5173 http://[::1]:5173 https://fonts.googleapis.com",
    
    // Font: Sudah oke
    "font-src 'self' data: https://fonts.gstatic.com",
    
    // Img: Tambahkan localhost & 127.0.0.1 agar icon/gambar dari Vite muncul
    "img-src 'self' data: http://localhost:5173 http://127.0.0.1:5173 http://[::1]:5173 https://www.facebook.com https://www.google-analytics.com",
    
    // Connect: Tambahkan 127.0.0.1 ws dan http
    "connect-src 'self' ws://localhost:5173 ws://127.0.0.1:5173 ws://[::1]:5173 http://localhost:5173 http://127.0.0.1:5173 http://[::1]:5173 https://www.google-analytics.com https://analytics.google.com",
    
    "frame-src 'self' {$midtransJs}",
    "frame-ancestors 'self'",
    "base-uri 'self'",
    "form-action 'self'",
]);
        $response->header('Content-Security-Policy', $csp);

        return $response;
    }
}
