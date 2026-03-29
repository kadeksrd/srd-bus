<?php

namespace App\Helpers;

class Rupiah
{
    /**
     * Format angka menjadi format Rupiah Indonesia
     * Contoh: 150000 → "Rp 150.000"
     */
    public static function format(int|float $amount, bool $short = false): string
    {
        if ($short && $amount >= 1_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000, 1, ',', '.') . ' jt';
        }

        if ($short && $amount >= 1_000) {
            return 'Rp ' . number_format($amount / 1_000, 0, ',', '.') . ' rb';
        }

        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Format tanpa simbol Rp
     */
    public static function number(int|float $amount): string
    {
        return number_format($amount, 0, ',', '.');
    }

    /**
     * Parse string Rupiah ke integer
     * "Rp 150.000" → 150000
     */
    public static function parse(string $value): int
    {
        // Remove Rp, spaces, dots
        $clean = preg_replace('/[Rp\s\.]/u', '', $value);
        // Replace comma decimal to dot
        $clean = str_replace(',', '.', $clean);

        return (int) $clean;
    }
}
