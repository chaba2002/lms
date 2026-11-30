<?php

return [
    'super_admin' => [
        'name' => env('SUPERADMIN_NAME', 'Super Admin'),
        'email' => env('SUPERADMIN_EMAIL'),
        'phone' => env('SUPERADMIN_PHONE'),
        'password' => env('SUPERADMIN_PASSWORD'),
    ],

    'site' => [
        'tagline' => env('LMS_TAGLINE', 'Jifunze ujuzi wa vitendo kupitia kozi za mtandaoni, popote ulipo.'),
        'contact_email' => env('LMS_CONTACT_EMAIL'),
        'contact_phone' => env('LMS_CONTACT_PHONE'),
        'whatsapp' => env('LMS_WHATSAPP'),   // mfano 255712345678
        'address' => env('LMS_ADDRESS'),
    ],
    
    'affiliate' => [
    'default_percent' => 10,
    'hold_days' => 7,
    'min_payout' => 10000,
    'cookie_days' => 30,
],
    'payments' => [
        'gateway' => env('PAYMENTS_GATEWAY', 'clickpesa'),   // clickpesa | fake (local tu)
        'reference_prefix' => 'LMS',                          // alphanumeric tu
        'min_amount' => (int) env('PAYMENTS_MIN_AMOUNT', 500),
        'order_ttl_hours' => 48,
        'max_attempts' => 5,
        'verify_with_api' => env('PAYMENTS_VERIFY_WITH_API', true),
        'require_signature' => env('PAYMENTS_REQUIRE_SIGNATURE', true),
    ],

    'certificate' => [
        'prefix' => 'CERT',
        'signatory_name' => env('LMS_CERT_SIGNATORY', ''),
        'signatory_title' => env('LMS_CERT_SIGNATORY_TITLE', 'Mkurugenzi'),
    ],

];
