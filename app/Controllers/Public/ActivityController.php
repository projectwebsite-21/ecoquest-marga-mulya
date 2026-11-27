<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Models\ActivityModel;
use App\Models\SettingModel;

final class ActivityController extends Controller
{
    public function index(): void
    {
        $settings = (new SettingModel())->getAllAsMap();
        $category = (string) ($_GET['category'] ?? 'semua');
        $activities = (new ActivityModel())->published($category);

        $this->view('public/activities', [
            'pageTitle' => 'Kegiatan & Organisasi — ' . ($settings['nama_desa'] ?? 'Desa Marga Mulya'),
            'activeMenu' => 'activities',
            'settings' => $settings,
            'activities' => $activities,
            'currentCategory' => $category,
        ]);
    }
}