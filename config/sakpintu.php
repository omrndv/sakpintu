<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Mode Demo Login (Khusus Demo / Penjurian)
    |--------------------------------------------------------------------------
    |
    | Default false agar aman di produksi instansi.
    | - SAKPINTU_DEMO_LOGIN=true : mengaktifkan demo login akun warga.
    | - SAK_DEMO_STAFF_LOGIN=true : mengaktifkan switcher cepat staff (juri)
    |   dan command `php artisan demo:reset`.
    |
    */
    'demo_login' => filter_var(env('SAKPINTU_DEMO_LOGIN', env('SAK_DEMO_LOGIN', false)), FILTER_VALIDATE_BOOLEAN),

    'demo_staff_login' => filter_var(env('SAK_DEMO_STAFF_LOGIN', false), FILTER_VALIDATE_BOOLEAN),

    'demo_reset_token' => (string) env('SAK_DEMO_RESET_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Allowlist Akun Demo Resmi
    |--------------------------------------------------------------------------
    |
    | Hanya email di daftar ini yang dapat digunakan oleh demo switcher dan
    | dikunci dari perubahan/penghapusan saat Mode Demo Penjurian aktif.
    |
    */
    'demo_accounts' => [
        'citizen' => 'warga@sakpintu.id',
        'cs' => 'cs@sakpintu.id',
        'polisi' => 'polisi@sakpintu.id',
        'pemda' => 'pemda@sakpintu.id',
        'super_admin' => 'admin@sakpintu.id',
    ],
];
