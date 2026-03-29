<?php

namespace App\Enums;

/**
 * Tipe kursi sesuai standar bus Indonesia
 */
enum SeatType: string
{
    // Kursi biasa (Executive, Bisnis)
    case Regular  = 'regular';

    // Kursi sleeper (bisa rebahan penuh)
    case Sleeper  = 'sleeper';

    // Kursi upper deck (sleeper lantai atas)
    case Upper    = 'upper';

    // Kursi lower deck (sleeper lantai bawah)
    case Lower    = 'lower';

    // Kursi VIP / Suite (space lebih luas)
    case Suite    = 'suite';

    // Tidak ada kursi (aisle / lorong / toilet area)
    case Empty    = 'empty';

    public function label(): string
    {
        return match($this) {
            self::Regular => 'Kursi Reguler',
            self::Sleeper => 'Sleeper',
            self::Upper   => 'Upper Deck',
            self::Lower   => 'Lower Deck',
            self::Suite   => 'Suite',
            self::Empty   => 'Kosong',
        };
    }

    public function isSleepType(): bool
    {
        return in_array($this, [self::Sleeper, self::Upper, self::Lower, self::Suite]);
    }
}
