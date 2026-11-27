<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Models\FacilityModel;
use App\Models\LandUseModel;
use App\Models\OfficialModel;
use App\Models\PotentialModel;
use App\Models\SettingModel;

final class ProfileController extends Controller
{
    public function index(): void
    {
        $settings = (new SettingModel())->getAllAsMap();

        $this->view('public/profile', [
            'pageTitle' => 'Profil Desa — ' . ($settings['nama_desa'] ?? 'Desa Marga Mulya'),
            'activeMenu' => 'profile',
            'settings' => $settings,
            'landUses' => (new LandUseModel())->all(),
            'officials' => (new OfficialModel())->all(),
            'facilities' => (new FacilityModel())->all(),
            'cultures' => (new PotentialModel())->published('budaya'),
        ]);
    }
}