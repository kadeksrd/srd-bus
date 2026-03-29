<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Gateway Aktif
    |--------------------------------------------------------------------------
    | Pilih gateway yang aktif: midtrans | doku | xendit
    | Bisa diubah via PAYMENT_GATEWAY di .env atau dari panel admin
    */
    'default' => env('PAYMENT_GATEWAY', 'midtrans'),

    /*
    |--------------------------------------------------------------------------
    | Midtrans
    |--------------------------------------------------------------------------
    | https://midtrans.com/
    | Payment gateway paling populer di Indonesia
    */
    'midtrans' => [
        'server_key'    => env('MIDTRANS_SERVER_KEY'),
        'client_key'    => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
        'is_sanitized'  => env('MIDTRANS_IS_SANITIZED', true),
        'is_3ds'        => env('MIDTRANS_IS_3DS', true),
        'snap_url'      => env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://app.midtrans.com/snap/v2/vtweb/'
            : 'https://app.sandbox.midtrans.com/snap/v2/vtweb/',
    ],

    /*
    |--------------------------------------------------------------------------
    | DOKU
    |--------------------------------------------------------------------------
    | https://doku.com/
    */
    'doku' => [
        'client_id'     => env('DOKU_CLIENT_ID'),
        'secret_key'    => env('DOKU_SECRET_KEY'),
        'is_production' => env('DOKU_IS_PRODUCTION', false),
        'base_url'      => env('DOKU_IS_PRODUCTION', false)
            ? 'https://api.doku.com'
            : 'https://api-sandbox.doku.com',
    ],

    /*
    |--------------------------------------------------------------------------
    | Xendit
    |--------------------------------------------------------------------------
    | https://xendit.co/
    */
    'xendit' => [
        'secret_key'      => env('XENDIT_SECRET_KEY'),
        'webhook_token'   => env('XENDIT_WEBHOOK_TOKEN'),
        'is_production'   => env('XENDIT_IS_PRODUCTION', false),
        'base_url'        => 'https://api.xendit.co',
    ],

    /*
    |--------------------------------------------------------------------------
    | Metode Pembayaran yang Didukung per Gateway
    |--------------------------------------------------------------------------
    */
    'methods' => [
        'midtrans' => [
            'bank_transfer' => ['BCA', 'BNI', 'BRI', 'Mandiri', 'Permata'],
            'ewallet'       => ['GoPay', 'ShopeePay', 'OVO', 'Dana'],
            'convenience'   => ['Alfamart', 'Indomaret'],
            'credit_card'   => true,
            'qris'          => true,
        ],
        'doku' => [
            'bank_transfer' => ['BCA', 'BNI', 'BRI', 'Mandiri', 'CIMB'],
            'ewallet'       => ['OVO', 'Dana', 'LinkAja'],
            'convenience'   => ['Alfamart', 'Indomaret'],
            'credit_card'   => true,
            'qris'          => true,
        ],
        'xendit' => [
            'bank_transfer' => ['BCA', 'BNI', 'BRI', 'Mandiri', 'Permata', 'BSI'],
            'ewallet'       => ['OVO', 'Dana', 'ShopeePay', 'LinkAja'],
            'convenience'   => ['Alfamart', 'Indomaret'],
            'credit_card'   => true,
            'qris'          => true,
        ],
    ],
];
