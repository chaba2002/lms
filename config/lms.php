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
];