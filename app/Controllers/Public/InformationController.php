<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Models\FacilityModel;
use App\Models\SettingModel;
use App\Models\StatisticModel;

final class InformationController extends Controller
{
    public function index(): void
    {
        $settings = (new SettingModel())->getAllAsMap();
        $groupedStats = (new StatisticModel())->getGroupedByDomain();
        $facilities = (new FacilityModel())->all();

        $this->view('public/information', [
            'pageTitle' => 'Informasi & Data Desa — ' . ($settings['nama_desa'] ?? 'Desa Marga Mulya'),
            'activeMenu' => 'information',
            'settings' => $settings,
            'groupedStats' => $groupedStats,
            'facilities' => $facilities,
        ]);
    }
}