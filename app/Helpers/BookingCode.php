<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class BookingCode
{
    /**
     * Generate kode booking unik SiPeTiket
     * Format: SPT-YYYYMMDD-XXXXXX
     * Contoh: SPT-20241215-A3K7XP
     */
    public static function generate(): string
    {
        $prefix = config('sipetik.booking.code_prefix', 'SPT');
        $date   = now('Asia/Jakarta')->format('Ymd');
        $random = strtoupper(Str::random(6));

        return "{$prefix}-{$date}-{$random}";
    }

    /**
     * Validasi format kode booking
     */
    public static function isValid(string $code): bool
    {
        return (bool) preg_match('/^[A-Z]{3}-\d{8}-[A-Z0-9]{6}$/', $code);
    }
}
