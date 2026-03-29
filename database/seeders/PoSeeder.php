<?php

namespace Database\Seeders;

use App\Models\Po;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PoSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |------------------------------------------------------------------
        | Single PO Mode — Hanya SRD Bus
        |------------------------------------------------------------------
        */
        Po::updateOrCreate(
            ['code' => 'SRD'],
            [
                'name'        => config('sipetik.po.name', 'SRD Bus'),
                'slug'        => config('sipetik.po.slug', 'srd-bus'),
                'code'        => 'SRD',
                'tagline'     => config('sipetik.po.tagline', 'Nyaman, Aman & Tepat Waktu'),
                'description' => 'SRD Bus adalah perusahaan otobus yang melayani perjalanan antar kota dengan armada modern dan pelayanan terbaik.',
                'email'       => config('sipetik.po.email', 'cs@srdbus.id'),
                'phone'       => config('sipetik.po.phone', '021-12345678'),
                'whatsapp'    => config('sipetik.po.whatsapp', '6281234567890'),
                'is_active'   => true,
                'is_verified' => true,
                'rating'      => 4.8,
            ]
        );

        $this->command->info('✅ SRD Bus berhasil di-seed sebagai single PO.');
    }
}
