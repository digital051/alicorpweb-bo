<?php

declare(strict_types=1);

if (!defined('APP_BOOTSTRAP')) {
    define('APP_BOOTSTRAP', true);
}

require __DIR__ . '/public/config.php';

$buildEnvironment = static function (string $environment): array {
    $db = CONFIG[$environment]['database'];

    return [
        'adapter' => 'mysql',
        'host' => $db['hostname'],
        'name' => $db['database'],
        'user' => $db['username'],
        'pass' => $db['password'],
        'port' => (int) $db['port'],
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
    ];
};

return [
    'paths' => [
        'migrations' => __DIR__ . '/database/migrations',
        'seeds' => __DIR__ . '/database/seeds',
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => ENVIRONMENT,
        'local' => $buildEnvironment('local'),
        'dev' => $buildEnvironment('dev'),
        'staging' => $buildEnvironment('staging'),
        'pro' => $buildEnvironment('pro'),
    ],
    'version_order' => 'creation',
];
