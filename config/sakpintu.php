<?php

return [

    'demo_login' => filter_var(env('SAKPINTU_DEMO_LOGIN', env('SAK_DEMO_LOGIN', false)), FILTER_VALIDATE_BOOLEAN),

    'demo_staff_login' => filter_var(env('SAK_DEMO_STAFF_LOGIN', false), FILTER_VALIDATE_BOOLEAN),

    'demo_reset_token' => (string) env('SAK_DEMO_RESET_TOKEN', ''),

    'demo_accounts' => [
        'citizen' => 'warga@sakpintu.id',
        'cs' => 'cs@sakpintu.id',
        'polisi' => 'polisi@sakpintu.id',
        'pemda' => 'pemda@sakpintu.id',
        'super_admin' => 'admin@sakpintu.id',
    ],
];
