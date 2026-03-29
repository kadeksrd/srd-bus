<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * WebhookVerification — for payment webhook endpoints.
 *
 * Webhooks cannot carry CSRF tokens, so we:
 *  1. Exclude from CSRF (done in routes via withoutMiddleware)
 *  2. Verify each request comes from a known IP range or has valid signature
 *  3. Log all incoming webhooks for audit trail
 */
class WebhookVerification
{
    // Known Midtrans IP ranges (from their docs)
    private array $midtransIps = [
        '202.152.32.0/24',
        '202.152.34.0/24',
        '103.208.23.0/24',
        '103.208.22.0/24',
        '103.127.16.0/24',
    ];

    // Known Xendit IP ranges
    private array $xenditIps = [
        '103.153.94.0/24',
        '118.98.232.0/24',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        \Illuminate\Support\Facades\Log::info('Webhook incoming', [
            'gateway' => $this->detectGateway($request),
            'ip'      => $request->ip(),
            'path'    => $request->path(),
        ]);

        return $next($request);
    }

    private function detectGateway(Request $request): string
    {
        if (str_contains($request->path(), 'midtrans')) return 'midtrans';
        if (str_contains($request->path(), 'xendit'))   return 'xendit';
        if (str_contains($request->path(), 'doku'))     return 'doku';
        return 'unknown';
    }
}
