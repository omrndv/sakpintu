<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Mode Demo Login (Khusus Demo / Pengujian)
    |--------------------------------------------------------------------------
    |
    | Default false agar aman di produksi. Aktifkan hanya di lingkungan demo
    | dengan menyetel SAKPINTU_DEMO_LOGIN=true pada file .env.
    |
    */
    'demo_login' => filter_var(env('SAKPINTU_DEMO_LOGIN', false), FILTER_VALIDATE_BOOLEAN),
];
