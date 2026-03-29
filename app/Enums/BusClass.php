<?php

namespace App\Enums;

enum BusClass: string
{
    case Sleeper    = 'sleeper';
    case Executive  = 'executive';
    case Business   = 'business';
    case Economy    = 'economy';
    case SuiteCombi = 'suite_combi';
    case Family     = 'family';

    public function label(): string
    {
        return match($this) {
            self::Sleeper    => 'Sleeper',
            self::Executive  => 'Executive',
            self::Business   => 'Bisnis',
            self::Economy    => 'Ekonomi',
            self::SuiteCombi => 'Suite Combi',
            self::Family     => 'Family',
        };
    }

    public function description(): string
    {
        return match($this) {
            self::Sleeper    => 'Kursi tidur / double deck bed',
            self::Executive  => 'Kursi 2-2, AC, reclining seat',
            self::Business   => 'Kursi standar, AC',
            self::Economy    => 'Non-AC, kursi tegak',
            self::SuiteCombi => 'Depan sleeper, belakang executive',
            self::Family     => 'Tata kursi campuran keluarga',
        };
    }

    public function sortOrder(): int
    {
        return match($this) {
            self::Sleeper    => 1,
            self::SuiteCombi => 2,
            self::Executive  => 3,
            self::Business   => 4,
            self::Family     => 5,
            self::Economy    => 6,
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(
            fn ($case) => [$case->value => $case->label()]
        )->toArray();
    }
}
