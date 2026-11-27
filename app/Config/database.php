<?php

declare(strict_types=1);

return [
    'host' => (string) app_env('DB_HOST', '127.0.0.1'),
    'port' => (int) app_env('DB_PORT', 3306),
    'database' => (string) app_env('DB_DATABASE', 'ecoquest_marga_mulya'),
    'username' => (string) app_env('DB_USERNAME', 'root'),
    'password' => (string) app_env('DB_PASSWORD', ''),
    'charset' => 'utf8mb4',
    'ssl' => (bool) app_env('DB_SSL', false),
];