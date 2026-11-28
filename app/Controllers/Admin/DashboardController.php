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
            'flashSuccess' => Session::flash('success'),
            'flashError' => Session::flash('error'),
        ], 'layouts/admin_layout');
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
        if (strlen($newPass) < 8) {
            Session::flash('error', 'Kata sandi baru minimal 8 karakter.');
            $this->redirect('/admin/dashboard');
        }
        if ($newPass !== $confirmPass) {
            Session::flash('error', 'Konfirmasi kata sandi baru tidak cocok.');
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