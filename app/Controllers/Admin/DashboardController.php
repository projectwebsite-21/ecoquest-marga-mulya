<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\ActivityModel;
use App\Models\GalleryModel;
use App\Models\MessageModel;
use App\Models\PotentialModel;
use App\Models\StatisticModel;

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
        ], 'layouts/admin_layout');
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