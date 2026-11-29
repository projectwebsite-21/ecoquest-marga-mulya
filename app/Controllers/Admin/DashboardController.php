<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Security;
use App\Core\Session;
use App\Models\ActivityModel;
use App\Models\GalleryModel;
use App\Models\MessageModel;
use App\Models\PotentialModel;
use App\Models\StatisticModel;
use App\Models\UserModel;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $msgModel = new MessageModel();
        $potCounts = (new PotentialModel())->countByType();

        $this->view('admin/dashboard', [
            'pageTitle' => 'Dashboard CMS — Desa Marga Mulya',
            'activeAdmin' => 'dashboard',
            'adminUser' => Session::get('admin_user'),
            'totalStats' => count((new StatisticModel())->all()),
            'totalPotentials' => array_sum($potCounts),
            'totalActivities' => count((new ActivityModel())->all()),
            'totalGalleries' => count((new GalleryModel())->all()),
            'newMessagesCount' => $msgModel->countNew(),
            'recentMessages' => array_slice($msgModel->all(), 0, 5),
            'adminUsers' => (new UserModel())->all(),
            'flashSuccess' => Session::flash('success'),
            'flashError' => Session::flash('error'),
        ], 'layouts/admin_layout');
    }

    public function storeUser(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $pass = (string) ($_POST['password'] ?? '');
        $role = ($_POST['role'] ?? 'operator') === 'superadmin' ? 'superadmin' : 'operator';

        $um = new UserModel();
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
            Session::flash('error', 'Nama, email valid, dan password minimal 8 karakter wajib diisi.');
            $this->redirect('/admin/dashboard');
        }
        if ($um->findByEmail($email)) {
            Session::flash('error', 'Email admin sudah terdaftar.');
            $this->redirect('/admin/dashboard');
        }
        $um->create($name, $email, Security::hashPassword($pass), $role);
        Session::flash('success', "Operator admin '{$name}' berhasil ditambahkan.");
        $this->redirect('/admin/dashboard');
    }

    public function updateUser(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $role = ($_POST['role'] ?? 'operator') === 'superadmin' ? 'superadmin' : 'operator';
        if ($id > 0 && $name !== '') {
            (new UserModel())->updateInfo($id, $name, $role);
            Session::flash('success', "Data operator '{$name}' diperbarui.");
        }
        $this->redirect('/admin/dashboard');
    }

    public function deleteUser(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $current = Session::get('admin_user');
        if ($id > 0 && $id !== (int) ($current['id'] ?? 0)) {
            (new UserModel())->delete($id);
            Session::flash('success', 'Akun operator dihapus.');
        } else {
            Session::flash('error', 'Tidak dapat menghapus akun yang sedang aktif login.');
        }
        $this->redirect('/admin/dashboard');
    }

    public function changePassword(): void
    {
        $admin = Session::get('admin_user');
        $userId = (int) ($admin['id'] ?? 0);
        $currentPass = (string) ($_POST['current_password'] ?? '');
        $newPass = (string) ($_POST['new_password'] ?? '');
        $confirmPass = (string) ($_POST['confirm_password'] ?? '');

        $userModel = new UserModel();
        $user = $userModel->findById($userId);

        if (!$user || !Security::verifyPassword($currentPass, $user['password_hash'])) {
            Session::flash('error', 'Kata sandi lama tidak sesuai.');
            $this->redirect('/admin/dashboard');
        }
        if (strlen($newPass) < 8 || $newPass !== $confirmPass) {
            Session::flash('error', 'Kata sandi baru minimal 8 karakter dan konfirmasi harus cocok.');
            $this->redirect('/admin/dashboard');
        }
        $userModel->updatePassword($userId, Security::hashPassword($newPass));
        Session::flash('success', 'Kata sandi Admin berhasil diperbarui.');
        $this->redirect('/admin/dashboard');
    }

    public function guide(): void
    {
        $this->view('admin/guide/index', [
            'pageTitle' => 'Panduan Perangkat Desa — CMS EcoQuest',
            'activeAdmin' => 'guide',
            'adminUser' => Session::get('admin_user'),
        ], 'layouts/admin_layout');
    }
}