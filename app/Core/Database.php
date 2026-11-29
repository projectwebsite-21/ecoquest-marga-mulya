<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $config = require dirname(__DIR__) . '/Config/database.php';

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 8,
        ];

        if ($config['ssl'] === true) {
            $caPath = dirname(__DIR__) . '/Config/isrgrootx1.pem';
            if (file_exists($caPath)) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
            }
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
        }

        try {
            self::$connection = new PDO($dsn, $config['username'], $config['password'], $options);
            try { self::$connection->exec("SET time_zone = '+07:00'"); } catch (\Throwable) {}
            return self::$connection;
        } catch (PDOException $e) {
            $isDebug = (bool) app_env('APP_DEBUG', false);
            $message = $isDebug
                ? 'Koneksi database gagal: ' . $e->getMessage()
                : 'Terjadi gangguan koneksi ke basis data.';
            throw new RuntimeException($message, (int) $e->getCode(), $e);
        }
    }

    public static function ping(): bool
    {
        try {
            $stmt = self::getConnection()->query('SELECT 1');
            return $stmt !== false;
        } catch (\Throwable) {
            return false;
        }
    }
}