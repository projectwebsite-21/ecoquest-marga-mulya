<?php

declare(strict_types=1);

namespace App\Core;

final class Security
{
    /** Escape output HTML untuk mencegah serangan XSS */
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        return (string) Session::get('_csrf', '');
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_token" value="' . self::e(self::csrfToken()) . '">';
    }

    public static function verifyCsrf(?string $token): bool
    {
        $sessionToken = self::csrfToken();
        if ($token === null || $token === '' || $sessionToken === '') {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}