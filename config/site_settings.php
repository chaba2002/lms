<?php

return [
    'groups' => [
        'brand' => 'Jina na maneno',
        'colors' => 'Rangi',
        'public' => 'Muonekano wa tovuti ya umma',
        'contact' => 'Mawasiliano',
    ],

    // 'config' = ufunguo wa config unaobadilishwa kiotomatiki (code yote iliyopo inaendelea kufanya kazi)
    'fields' => [
        'site_name' => ['group' => 'brand', 'type' => 'text', 'label' => 'Jina la tovuti',
            'default' => env('APP_NAME', 'lms'), 'rules' => ['required', 'string', 'max:60'], 'config' => 'app.name'],
        'tagline' => ['group' => 'brand', 'type' => 'text', 'label' => 'Kichwa kikuu cha ukurasa wa mwanzo',
            'default' => env('LMS_TAGLINE', 'Jifunze kwa vitendo, popote ulipo.'), 'rules' => ['required', 'string', 'max:150'], 'config' => 'lms.site.tagline'],
        'hero_subtitle' => ['group' => 'brand', 'type' => 'textarea', 'label' => 'Maelezo chini ya kichwa kikuu',
            'default' => 'Jifunze kwa kasi yako, kwa simu au kompyuta, kupitia video na maelezo ya hatua kwa hatua.', 'rules' => ['required', 'string', 'max:300']],

        'primary_color' => ['group' => 'colors', 'type' => 'color', 'label' => 'Rangi kuu (vitufe, viungo)',
            'default' => '#206bc4', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/']],
        'sidebar_color' => ['group' => 'colors', 'type' => 'color', 'label' => 'Rangi ya menyu ya pembeni',
            'default' => '#212121', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/']],

        'contact_phone' => ['group' => 'contact', 'type' => 'text', 'label' => 'Namba ya simu',
            'default' => env('LMS_CONTACT_PHONE'), 'rules' => ['nullable', 'string', 'max:30'], 'config' => 'lms.site.contact_phone'],
        'whatsapp' => ['group' => 'contact', 'type' => 'text', 'label' => 'Namba ya WhatsApp (mfano 255712345678)',
            'default' => env('LMS_WHATSAPP'), 'rules' => ['nullable', 'digits_between:10,15'], 'config' => 'lms.site.whatsapp'],
        'contact_email' => ['group' => 'contact', 'type' => 'email', 'label' => 'Barua pepe',
            'default' => env('LMS_CONTACT_EMAIL'), 'rules' => ['nullable', 'email', 'max:120'], 'config' => 'lms.site.contact_email'],
        'address' => ['group' => 'contact', 'type' => 'text', 'label' => 'Anwani',
            'default' => env('LMS_ADDRESS'), 'rules' => ['nullable', 'string', 'max:150'], 'config' => 'lms.site.address'],
            'header_color' => ['group' => 'public', 'type' => 'color', 'label' => 'Rangi ya upau wa juu (header)',
    'default' => '#ffffff', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/']],
'hero_color' => ['group' => 'public', 'type' => 'color', 'label' => 'Rangi ya eneo kuu la mwanzo (hero), mwanzo',
    'default' => '#e7f0fa', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/']],
'hero_color_2' => ['group' => 'public', 'type' => 'color', 'label' => 'Rangi ya hero, mwisho (iwe sawa na ya mwanzo kama hutaki mchanganyiko)',
    'default' => '#cfe2f7', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/']],
'footer_color' => ['group' => 'public', 'type' => 'color', 'label' => 'Rangi ya sehemu ya chini (footer)',
    'default' => '#1d273b', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/']],
    ],
];