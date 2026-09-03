<?php

return [
    'default' => 'group',

    'hosts' => [
        'arnur.id' => 'group',
        'www.arnur.id' => 'group',
        'tech.arnur.id' => 'tech',
        '3dprint.arnur.id' => '3dprint',
        'sugar.arnur.id' => 'sugar',
        'store.arnur.id' => 'store',
        'arnur-group.test' => 'group',
        'www.arnur-group.test' => 'group',
        'tech.arnur-group.test' => 'tech',
        '3dprint.arnur-group.test' => '3dprint',
        'sugar.arnur-group.test' => 'sugar',
        'store.arnur-group.test' => 'store',
        'localhost' => 'group',
        '127.0.0.1' => 'group',
    ],

    'views' => [
        'group' => 'sites.group',
        'tech' => 'sites.tech',
        '3dprint' => 'sites.3dprint',
        'sugar' => 'sites.sugar',
        'store' => 'sites.store',
    ],
];
