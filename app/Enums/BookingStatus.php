<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending    = 'pending';      // Baru dibuat, belum dibayar
    case Confirmed  = 'confirmed';    // Pembayaran berhasil
    case Cancelled  = 'cancelled';    // Dibatalkan
    case Expired    = 'expired';      // Waktu bayar habis
    case Refunded   = 'refunded';     // Dana dikembalikan
    case Completed  = 'completed';    // Perjalanan selesai

    public function label(): string
    {
        return match($this) {
            self::Pending   => 'Menunggu Pembayaran',
            self::Confirmed => 'Terkonfirmasi',
            self::Cancelled => 'Dibatalkan',
            self::Expired   => 'Kadaluarsa',
            self::Refunded  => 'Dana Dikembalikan',
            self::Completed => 'Selesai',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pending   => 'warning',
            self::Confirmed => 'success',
            self::Cancelled => 'danger',
            self::Expired   => 'gray',
            self::Refunded  => 'info',
            self::Completed => 'primary',
        };
    }

    public function isPaid(): bool
    {
        return in_array($this, [self::Confirmed, self::Completed]);
    }

    public function isCancellable(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed]);
    }
}
