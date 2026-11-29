<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\LandUseModel;
use App\Models\SettingModel;

final class SettingController extends Controller
{
    public function index(): void
    {
        $this->view('admin/settings/index', [
            'pageTitle' => 'Pengaturan Profil & Geografis — CMS',
            'activeAdmin' => 'settings',
            'adminUser' => Session::get('admin_user'),
            'settingsList' => (new SettingModel())->all(),
            'landUses' => (new LandUseModel())->all(),
            'flashSuccess' => Session::flash('success'),
        ], 'layouts/admin_layout');
    }

    public function update(): void
    {
        $model = new SettingModel();
        $values = $_POST['settings'] ?? [];
        if (is_array($values)) {
            foreach ($values as $key => $val) {
                $model->updateValue((string) $key, trim((string) $val));
            }
        }
        Session::flash('success', 'Profil dan pengaturan geografis desa berhasil diperbarui.');
        $this->redirect('/admin/settings');
    }

    public function storeLandUse(): void
    {
        $cat = trim((string) ($_POST['category_name'] ?? ''));
        $area = (float) ($_POST['area_hectares'] ?? 0);
        if ($cat !== '') {
            (new LandUseModel())->create($cat, $area, (int) date('Y'));
            Session::flash('success', 'Data penggunaan lahan ditambahkan.');
        }
        $this->redirect('/admin/settings');
    }

    public function deleteLandUse(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new LandUseModel())->delete($id);
            Session::flash('success', 'Data penggunaan lahan dihapus.');
        }
        $this->redirect('/admin/settings');
    }

    public function updateLandUse(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $cat = trim((string) ($_POST['category_name'] ?? ''));
        $area = (float) ($_POST['area_hectares'] ?? 0);
        if ($id > 0 && $cat !== '') {
            (new LandUseModel())->update($id, $cat, $area);
            Session::flash('success', "Data penggunaan lahan '{$cat}' diperbarui.");
        }
        $this->redirect('/admin/settings');
    }
}