<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Models\GalleryModel;
use App\Models\SettingModel;

final class GalleryController extends Controller
{
    public function index(): void
    {
        $settings = (new SettingModel())->getAllAsMap();
        $category = (string) ($_GET['category'] ?? 'semua');
        $galleries = (new GalleryModel())->all($category);

        $this->view('public/gallery', [
            'pageTitle' => 'Galeri Desa — ' . ($settings['nama_desa'] ?? 'Desa Marga Mulya'),
            'activeMenu' => 'gallery',
            'settings' => $settings,
            'galleries' => $galleries,
            'currentCategory' => $category,
        ]);
    }
}