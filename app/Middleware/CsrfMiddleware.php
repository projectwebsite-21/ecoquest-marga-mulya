<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Security;

final class CsrfMiddleware
{
    public function handle(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($method !== 'POST') {
            return;
        }

        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!Security::verifyCsrf($token)) {
            http_response_code(403);
            header('Content-Type: text/html; charset=utf-8');
            echo '<h1>403 - Sesi Formulir Tidak Valid (CSRF)</h1><p>Silakan muat ulang halaman dan coba lagi.</p>';
            exit;
        }
    }
}