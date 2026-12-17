<?php

if (!defined('APP_BOOTSTRAP')) {
    // Si alguien llama config.php directo por URL:
    http_response_code(404);   // o 403 si prefieres
    exit;
}

const ENVIRONMENT = 'staging';

$LOCAL_STORAGE = [
    'public_url' => '/s3',
    'public_path' => 's3',
];

$CONFIG = array(
    'pro' => [
        'url' => 'https://phpstack-1386317-6842205.cloudwaysapps.com',
        'storage' => $LOCAL_STORAGE,
        'database' => [
            'hostname' => '155.138.149.104',
            'database' => 'gbxfzhhywc',
            'username' => 'gbxfzhhywc',
            'password' => 'nTawnTVK4g',
            'port' => '3306',
        ]

    ],
    'staging' => [
        'url' => 'https://phpstack-1386317-6842207.cloudwaysapps.com',
        'storage' => $LOCAL_STORAGE,
        'database' => [
            'hostname' => '155.138.149.104',
            'database' => 'arcwftccdr',
            'username' => 'arcwftccdr',
            'password' => '4t9aEcpSXP',
            'port' => '3306',
        ]
    ],
    'dev' => [
        'url' => 'http://alicorpweb-bo.local',
        'storage' => $LOCAL_STORAGE,
        'database' => [
            'hostname' => '155.138.149.104',
            'database' => 'arcwftccdr',
            'username' => 'arcwftccdr',
            'password' => '4t9aEcpSXP',
            'port' => '3306',
        ]
    ],
    'local' => [
        'url' => 'http://alicorpweb-bo.local',
        'storage' => $LOCAL_STORAGE,
        'database' => [
            'hostname' => '155.138.149.104',
            'database' => 'arcwftccdr',
            'username' => 'arcwftccdr',
            'password' => '4t9aEcpSXP',
            'port' => '3306',
        ]
    ],
);
define("CONFIG", $CONFIG);
