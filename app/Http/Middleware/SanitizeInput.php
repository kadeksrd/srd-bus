<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * SanitizeInput — trim whitespace and strip tags from all string inputs.
 * Applied globally to prevent XSS via stored user input.
 *
 * Exceptions:
 *  - Password fields (never modify)
 *  - File uploads
 *  - Fields explicitly excluded
 */
class SanitizeInput
{
    protected array $except = [
        'password',
        'password_confirmation',
        'current_password',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();
        $clean = $this->sanitize($input);
        $request->merge($clean);

        return $next($request);
    }

    private function sanitize(array $data): array
    {
        foreach ($data as $key => $value) {
            if (in_array($key, $this->except)) {
                continue;
            }

            if (is_array($value)) {
                $data[$key] = $this->sanitize($value);
            } elseif (is_string($value)) {
                // Trim whitespace
                $trimmed = trim($value);

                // Strip HTML tags from passenger names, contact info
                // (allow nothing — bus booking doesn't need HTML)
                $data[$key] = strip_tags($trimmed);
            }
        }

        return $data;
    }
}
