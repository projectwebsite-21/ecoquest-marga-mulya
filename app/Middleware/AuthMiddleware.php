<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Session;

final class AuthMiddleware
{
    public function handle(): void
    {
        $user = Session::get('admin_user');
        if (!is_array($user) || empty($user['id'])) {
            Session::flash('error', 'Silakan login terlebih dahulu untuk mengakses CMS.');
            header('Location: /admin/login');
            exit;
        }
    }
}