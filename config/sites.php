<?php

return [
    'default' => 'group',

    'hosts' => [
        'arnur.id' => 'group',
        'www.arnur.id' => 'group',
        'tech.arnur.id' => 'tech',
        '3d.arnur.id' => '3dprint',
        '3dprint.arnur.id' => '3dprint',
        'sugar.arnur.id' => 'sugar',
        'store.arnur.id' => 'store',
        'arnur-group.test' => 'group',
        'www.arnur-group.test' => 'group',
        'tech.arnur-group.test' => 'tech',
        '3d.arnur-group.test' => '3dprint',
        '3dprint.arnur-group.test' => '3dprint',
        'sugar.arnur-group.test' => 'sugar',
        'store.arnur-group.test' => 'store',
        'group.localhost' => 'group',
        'tech.localhost' => 'tech',
        '3dprint.localhost' => '3dprint',
        'sugar.localhost' => 'sugar',
        'store.localhost' => 'store',
        'localhost' => 'group',
        '127.0.0.1' => 'group',
    ],

    'views' => [
        'group' => 'site.home',
        'tech' => 'site.home',
        '3dprint' => 'site.home',
        'sugar' => 'site.home',
        'store' => 'site.home',
    ],

    'urls' => [
        'group' => env('SITE_GROUP_URL', 'https://arnur.id'),
        'tech' => env('SITE_TECH_URL', 'https://tech.arnur.id'),
        '3dprint' => env('SITE_3DPRINT_URL', 'https://3d.arnur.id'),
        'sugar' => env('SITE_SUGAR_URL', 'https://sugar.arnur.id'),
        'store' => env('SITE_STORE_URL', 'https://store.arnur.id'),
    ],
];
