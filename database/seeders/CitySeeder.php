<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            // ─── Jawa ────────────────────────────────────────────
            ['name' => 'Jakarta', 'code' => 'JKT', 'province' => 'DKI Jakarta', 'province_code' => '31',
             'latitude' => -6.2088, 'longitude' => 106.8456, 'popularity' => 100,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Bandung', 'code' => 'BDG', 'province' => 'Jawa Barat', 'province_code' => '32',
             'latitude' => -6.9175, 'longitude' => 107.6191, 'popularity' => 90,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Yogyakarta', 'code' => 'YGY', 'province' => 'DI Yogyakarta', 'province_code' => '34',
             'latitude' => -7.7956, 'longitude' => 110.3695, 'popularity' => 88,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Surabaya', 'code' => 'SBY', 'province' => 'Jawa Timur', 'province_code' => '35',
             'latitude' => -7.2575, 'longitude' => 112.7521, 'popularity' => 95,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Semarang', 'code' => 'SMG', 'province' => 'Jawa Tengah', 'province_code' => '33',
             'latitude' => -6.9667, 'longitude' => 110.4167, 'popularity' => 82,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Solo', 'code' => 'SLO', 'province' => 'Jawa Tengah', 'province_code' => '33',
             'latitude' => -7.5755, 'longitude' => 110.8243, 'popularity' => 78,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Malang', 'code' => 'MLG', 'province' => 'Jawa Timur', 'province_code' => '35',
             'latitude' => -7.9797, 'longitude' => 112.6304, 'popularity' => 75,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Bogor', 'code' => 'BGR', 'province' => 'Jawa Barat', 'province_code' => '32',
             'latitude' => -6.5971, 'longitude' => 106.8060, 'popularity' => 70,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Bekasi', 'code' => 'BKS', 'province' => 'Jawa Barat', 'province_code' => '32',
             'latitude' => -6.2383, 'longitude' => 106.9756, 'popularity' => 68,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Purwokerto', 'code' => 'PWK', 'province' => 'Jawa Tengah', 'province_code' => '33',
             'latitude' => -7.4241, 'longitude' => 109.2333, 'popularity' => 60,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Cilacap', 'code' => 'CLC', 'province' => 'Jawa Tengah', 'province_code' => '33',
             'latitude' => -7.7133, 'longitude' => 109.0138, 'popularity' => 55,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Cirebon', 'code' => 'CRB', 'province' => 'Jawa Barat', 'province_code' => '32',
             'latitude' => -6.7320, 'longitude' => 108.5523, 'popularity' => 58,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Tasikmalaya', 'code' => 'TSM', 'province' => 'Jawa Barat', 'province_code' => '32',
             'latitude' => -7.3274, 'longitude' => 108.2207, 'popularity' => 50,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Magelang', 'code' => 'MGL', 'province' => 'Jawa Tengah', 'province_code' => '33',
             'latitude' => -7.4709, 'longitude' => 110.2178, 'popularity' => 48,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Kediri', 'code' => 'KDR', 'province' => 'Jawa Timur', 'province_code' => '35',
             'latitude' => -7.8219, 'longitude' => 112.0183, 'popularity' => 50,
             'timezone' => 'Asia/Jakarta'],

            // ─── Sumatera ────────────────────────────────────────
            ['name' => 'Medan', 'code' => 'MDN', 'province' => 'Sumatera Utara', 'province_code' => '12',
             'latitude' => 3.5952, 'longitude' => 98.6722, 'popularity' => 72,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Palembang', 'code' => 'PLB', 'province' => 'Sumatera Selatan', 'province_code' => '16',
             'latitude' => -2.9761, 'longitude' => 104.7754, 'popularity' => 65,
             'timezone' => 'Asia/Jakarta'],

            ['name' => 'Lampung', 'code' => 'LPG', 'province' => 'Lampung', 'province_code' => '18',
             'latitude' => -5.4500, 'longitude' => 105.2667, 'popularity' => 60,
             'timezone' => 'Asia/Jakarta'],

            // ─── Kalimantan ──────────────────────────────────────
            ['name' => 'Balikpapan', 'code' => 'BPN', 'province' => 'Kalimantan Timur', 'province_code' => '64',
             'latitude' => -1.2379, 'longitude' => 116.8529, 'popularity' => 55,
             'timezone' => 'Asia/Makassar'],

            // ─── Bali ────────────────────────────────────────────
            ['name' => 'Denpasar', 'code' => 'DPS', 'province' => 'Bali', 'province_code' => '51',
             'latitude' => -8.6705, 'longitude' => 115.2126, 'popularity' => 80,
             'timezone' => 'Asia/Makassar'],

            ['name' => 'Singaraja', 'code' => 'SGA', 'province' => 'Bali', 'province_code' => '51',
             'latitude' => -8.1120, 'longitude' => 115.0882, 'popularity' => 45,
             'timezone' => 'Asia/Makassar'],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['code' => $city['code']],
                array_merge($city, [
                    'slug'      => \Illuminate\Support\Str::slug($city['name']),
                    'is_active' => true,
                ])
            );
        }

        $this->command->info('✅ ' . count($cities) . ' kota berhasil di-seed.');
    }
}
