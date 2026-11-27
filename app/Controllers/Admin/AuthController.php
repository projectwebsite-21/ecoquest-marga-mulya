<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Security;
use App\Core\Session;
use App\Models\UserModel;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Session::get('admin_user')) {
            $this->redirect('/admin/dashboard');
        }

        $this->view('admin/login', [
            'pageTitle' => 'Login CMS Desa Marga Mulya',
            'flashError' => Session::flash('error'),
            'flashSuccess' => Session::flash('success'),
        ], null);
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $user = (new UserModel())->findByEmail($email);
        if (!$user || !Security::verifyPassword($password, $user['password_hash'])) {
            Session::flash('error', 'Email atau kata sandi salah.');
            $this->redirect('/admin/login');
        }

        Session::set('admin_user', [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]);

        $this->redirect('/admin/dashboard');
    }

    public function logout(): void
    {
        Session::destroy();
        $this->redirect('/admin/login');
    }
}