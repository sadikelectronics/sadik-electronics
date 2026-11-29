<?php

return [
    'frontend_domain' => env('FRONTEND_DOMAIN', 'localhost'),
    'admin_domain' => env('ADMIN_DOMAIN', 'admin.localhost'),
    'order_prefix' => env('ORDER_PREFIX', 'SE'),
    'referral_points' => 50,
    'order_alert_email' => env('ORDER_ALERT_EMAIL'),

    'company' => [
        'name' => 'Sadik Electronics',
        'address' => 'Chapani Hat, Dimla, Nilphamari - 5350',
        'email' => 'info@sadikelectronics.com',
        'phone' => '+880 1805-453212',
    ],
];
