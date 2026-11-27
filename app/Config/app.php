<?php

declare(strict_types=1);

use Dotenv\Dotenv;

$rootPath = dirname(__DIR__, 2);

if (file_exists($rootPath . '/.env')) {
    $dotenv = Dotenv::createImmutable($rootPath);
    $dotenv->safeLoad();
}

if (!function_exists('app_env')) {
    function app_env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }

        return match (strtolower((string) $value)) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'null', '(null)' => null,
            default => $value,
        };
    }
}

date_default_timezone_set('Asia/Jakarta');

return [
    'name' => (string) app_env('APP_NAME', 'EcoQuest Desa Marga Mulya'),
    'env' => (string) app_env('APP_ENV', 'production'),
    'debug' => (bool) app_env('APP_DEBUG', false),
    'key' => (string) app_env('APP_KEY', 'ecoquest-default-secret-key-change-me-32chars'),
    'root_path' => $rootPath,
    'views_path' => $rootPath . '/resources/views',
];