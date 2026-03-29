<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mode Sistem
    |--------------------------------------------------------------------------
    | single      = Satu PO Bus / white-label (SRD Bus menggunakan mode ini)
    | marketplace = Multi-PO seperti Traveloka Bus / RedBus
    */
    'mode' => env('SIPETIK_MODE', 'single'),

    /*
    |--------------------------------------------------------------------------
    | Identitas PO Bus — SRD Bus (single mode)
    |--------------------------------------------------------------------------
    */
    'po' => [
        'name'     => env('PO_NAME',    'SRD Bus'),
        'slug'     => env('PO_SLUG',    'srd-bus'),
        'code'     => env('PO_CODE',    'SRD'),
        'tagline'  => env('PO_TAGLINE', 'Nyaman, Aman & Tepat Waktu'),
        'whatsapp' => env('PO_WHATSAPP', '6281234567890'),
        'email'    => env('PO_EMAIL',   'cs@srdbus.id'),
        'phone'    => env('PO_PHONE',   '021-12345678'),
        'address'  => env('PO_ADDRESS', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Mata Uang
    |--------------------------------------------------------------------------
    */
    'currency' => [
        'code'     => env('SIPETIK_CURRENCY', 'IDR'),
        'symbol'   => 'Rp',
        'locale'   => 'id_ID',
        'decimals' => 0,
    ],

    /*
    |--------------------------------------------------------------------------
    | Booking
    |--------------------------------------------------------------------------
    */
    'booking' => [
        // Berapa menit booking kadaluarsa sebelum pembayaran
        'expiry_minutes'   => env('SIPETIK_BOOKING_EXPIRY_MINUTES', 30),

        // Maksimum penumpang dalam satu booking
        'max_passengers'   => env('SIPETIK_MAX_PASSENGERS', 6),

        // Biaya layanan per tiket (Rupiah)
        'service_fee'      => env('SIPETIK_SERVICE_FEE', 5000),

        // Kode prefix nomor booking (ikut kode PO)
        'code_prefix'      => env('PO_CODE', 'SRD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Zona Waktu Indonesia
    |--------------------------------------------------------------------------
    | WIB  = Asia/Jakarta   (UTC+7)
    | WITA = Asia/Makassar  (UTC+8)
    | WIT  = Asia/Jayapura  (UTC+9)
    */
    'timezones' => [
        'WIB'  => 'Asia/Jakarta',
        'WITA' => 'Asia/Makassar',
        'WIT'  => 'Asia/Jayapura',
    ],

    /*
    |--------------------------------------------------------------------------
    | Kontak & Support
    |--------------------------------------------------------------------------
    */
    'contact' => [
        'admin_email'  => env('SIPETIK_ADMIN_EMAIL', 'admin@srdbus.id'),
        'whatsapp'     => env('SIPETIK_WHATSAPP_NUMBER', '6281234567890'),
        'cs_hours'     => '07:00 - 22:00 WIB',
    ],

    /*
    |--------------------------------------------------------------------------
    | Kelas Bus Indonesia
    |--------------------------------------------------------------------------
    */
    'bus_classes' => [
        'sleeper'     => [
            'label'       => 'Sleeper',
            'description' => 'Kursi tidur / double deck bed',
            'icon'        => 'sleeper',
        ],
        'executive'   => [
            'label'       => 'Executive',
            'description' => 'Kursi 2-2, AC, reclining seat',
            'icon'        => 'executive',
        ],
        'business'    => [
            'label'       => 'Bisnis',
            'description' => 'Kursi standar, AC',
            'icon'        => 'business',
        ],
        'economy'     => [
            'label'       => 'Ekonomi',
            'description' => 'Non-AC, kursi tegak',
            'icon'        => 'economy',
        ],
        'suite_combi' => [
            'label'       => 'Suite Combi',
            'description' => 'Depan sleeper, belakang kursi executive',
            'icon'        => 'suite_combi',
        ],
        'family'      => [
            'label'       => 'Family',
            'description' => 'Tata kursi campuran untuk keluarga',
            'icon'        => 'family',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Fasilitas Bus
    |--------------------------------------------------------------------------
    */
    'facilities' => [
        'ac'            => ['label' => 'AC',            'icon' => 'snowflake'],
        'wifi'          => ['label' => 'WiFi',          'icon' => 'wifi'],
        'toilet'        => ['label' => 'Toilet',        'icon' => 'toilet'],
        'usb_charger'   => ['label' => 'USB Charger',   'icon' => 'charging'],
        'selimut'       => ['label' => 'Selimut',       'icon' => 'blanket'],
        'bantal'        => ['label' => 'Bantal',        'icon' => 'pillow'],
        'makan'         => ['label' => 'Makan',         'icon' => 'food'],
        'hiburan'       => ['label' => 'Hiburan',       'icon' => 'tv'],
        'footrest'      => ['label' => 'Footrest',      'icon' => 'footrest'],
        'reclining_seat'=> ['label' => 'Reclining Seat','icon' => 'seat'],
        'bagasi'        => ['label' => 'Bagasi',        'icon' => 'luggage'],
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO
    |--------------------------------------------------------------------------
    */
    'seo' => [
        'site_name'    => env('PO_NAME', 'SRD Bus'),
        'tagline'      => 'Pesan Tiket Bus SRD Online Mudah & Murah',
        'description'  => 'Pesan tiket bus SRD secara online. Jadwal lengkap, harga terbaik, pembayaran mudah via transfer, e-wallet & QRIS.',
        'keywords'     => 'tiket bus SRD, pesan tiket SRD Bus, jadwal SRD Bus, harga tiket SRD',
        'og_image'     => '/images/og-srdbus.jpg',
        'twitter'      => '@srdbus_id',
    ],
];
