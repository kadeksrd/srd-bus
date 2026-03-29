<?php

namespace App\Enums;

enum SeatStatus: string
{
    case Available = 'available';   // Tersedia
    case Booked    = 'booked';      // Sudah dipesan dan dibayar
    case Held      = 'held';        // Sedang di-checkout (lock sementara)
    case Ladies    = 'ladies';      // Khusus perempuan
    case Disabled  = 'disabled';    // Tidak tersedia (rusak / reserved)

    public function label(): string
    {
        return match($this) {
            self::Available => 'Tersedia',
            self::Booked    => 'Terisi',
            self::Held      => 'Sedang Dipilih',
            self::Ladies    => 'Khusus Wanita',
            self::Disabled  => 'Tidak Tersedia',
        };
    }

    public function isSelectable(): bool
    {
        return in_array($this, [self::Available, self::Ladies]);
    }
}
