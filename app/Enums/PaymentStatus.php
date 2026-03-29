<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending    = 'pending';
    case Processing = 'processing';
    case Success    = 'success';
    case Failed     = 'failed';
    case Expired    = 'expired';
    case Refunded   = 'refunded';

    public function label(): string
    {
        return match($this) {
            self::Pending    => 'Menunggu',
            self::Processing => 'Diproses',
            self::Success    => 'Berhasil',
            self::Failed     => 'Gagal',
            self::Expired    => 'Kadaluarsa',
            self::Refunded   => 'Dikembalikan',
        };
    }

    public function isSuccessful(): bool
    {
        return $this === self::Success;
    }
}
