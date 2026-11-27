<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Models\PotentialModel;
use App\Models\SettingModel;

final class PotentialController extends Controller
{
    public function index(): void
    {
        $settings = (new SettingModel())->getAllAsMap();
        $type = (string) ($_GET['type'] ?? 'semua');
        $search = (string) ($_GET['q'] ?? '');

        $model = new PotentialModel();

        $this->view('public/potentials', [
            'pageTitle' => 'Potensi Wisata, Budaya & UMKM — ' . ($settings['nama_desa'] ?? 'Desa Marga Mulya'),
            'activeMenu' => 'potentials',
            'settings' => $settings,
            'potentials' => $model->published($type, $search),
            'counts' => $model->countByType(),
            'currentType' => $type,
            'searchQuery' => $search,
        ]);
    }
}