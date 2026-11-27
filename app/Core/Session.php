<?php

declare(strict_types=1);

namespace App\Core;

final class Session
{
    private const COOKIE_NAME = 'ecoquest_session';
    private const TTL_SECONDS = 7200; // 2 jam

    private static array $data = [];
    private static bool $started = false;

    public static function start(): void
    {
        if (self::$started) {
            return;
        }

        self::$data = self::readCookie();

        // Pastikan CSRF token selalu tersedia sejak awal request
        if (empty(self::$data['_csrf'])) {
            self::$data['_csrf'] = bin2hex(random_bytes(32));
            self::writeCookie();
        }

        self::$started = true;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return self::$data[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        self::start();
        self::$data[$key] = $value;
        self::writeCookie();
    }

    public static function remove(string $key): void
    {
        self::start();
        unset(self::$data[$key]);
        self::writeCookie();
    }

    public static function flash(string $key, mixed $value = null): mixed
    {
        self::start();

        if ($value !== null) {
            self::$data['_flash'][$key] = $value;
            self::writeCookie();
            return null;
        }

        $flashValue = self::$data['_flash'][$key] ?? null;
        if (isset(self::$data['_flash'][$key])) {
            unset(self::$data['_flash'][$key]);
            self::writeCookie();
        }

        return $flashValue;
    }

    public static function destroy(): void
    {
        self::$data = ['_csrf' => bin2hex(random_bytes(32))];
        self::writeCookie();
    }

    private static function getSecretKey(): string
    {
        return (string) app_env('APP_KEY', 'ecoquest-default-secret-key-change-me-32chars');
    }

    private static function readCookie(): array
    {
        $raw = $_COOKIE[self::COOKIE_NAME] ?? '';
        if ($raw === '' || !str_contains($raw, '.')) {
            return [];
        }

        [$payloadB64, $signature] = explode('.', $raw, 2);
        $expectedSig = hash_hmac('sha256', $payloadB64, self::getSecretKey());

        if (!hash_equals($expectedSig, $signature)) {
            return [];
        }

        $decoded = json_decode(base64_decode($payloadB64, true) ?: '', true);
        if (!is_array($decoded)) {
            return [];
        }

        if (($decoded['_exp'] ?? 0) < time()) {
            return [];
        }

        return $decoded;
    }

    private static function writeCookie(): void
    {
        if (headers_sent()) {
            return;
        }

        self::$data['_exp'] = time() + self::TTL_SECONDS;
        $payloadB64 = base64_encode(json_encode(self::$data, JSON_UNESCAPED_UNICODE));
        $signature = hash_hmac('sha256', $payloadB64, self::getSecretKey());
        $value = $payloadB64 . '.' . $signature;

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

        setcookie(self::COOKIE_NAME, $value, [
            'expires' => time() + self::TTL_SECONDS,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        $_COOKIE[self::COOKIE_NAME] = $value;
    }
}