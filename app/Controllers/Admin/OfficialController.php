<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\FacilityModel;
use App\Models\OfficialModel;

final class OfficialController extends Controller
{
    public function index(): void
    {
        $this->view('admin/officials/index', [
            'pageTitle' => 'Aparat Desa & Fasilitas — CMS',
            'activeAdmin' => 'officials',
            'adminUser' => Session::get('admin_user'),
            'officials' => (new OfficialModel())->all(),
            'facilities' => (new FacilityModel())->all(),
            'flashSuccess' => Session::flash('success'),
        ], 'layouts/admin_layout');
    }

    public function storeOfficial(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $position = trim((string) ($_POST['position'] ?? ''));
        if ($name !== '' && $position !== '') {
            (new OfficialModel())->create([
                'name' => $name,
                'position' => $position,
                'level' => $_POST['level'] ?? 'desa',
                'gender' => $_POST['gender'] ?? 'L',
                'education' => trim((string) ($_POST['education'] ?? 'SLTA')),
                'status' => trim((string) ($_POST['status'] ?? 'Aktif')),
                'photo_url' => '/assets/img/avatar-default.svg',
                'display_order' => (int) ($_POST['display_order'] ?? 10),
            ]);
            Session::flash('success', 'Aparat desa berhasil ditambahkan.');
        }
        $this->redirect('/admin/officials');
    }

    public function deleteOfficial(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new OfficialModel())->delete($id);
            Session::flash('success', 'Data aparat dihapus.');
        }
        $this->redirect('/admin/officials');
    }

    public function storeFacility(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name !== '') {
            (new FacilityModel())->create([
                'category' => $_POST['category'] ?? 'pemerintahan',
                'sub_type' => trim((string) ($_POST['sub_type'] ?? 'Umum')),
                'name' => $name,
                'quantity' => (int) ($_POST['quantity'] ?? 1),
                'condition_note' => trim((string) ($_POST['condition_note'] ?? 'Baik')),
                'latitude' => trim((string) ($_POST['latitude'] ?? '')),
                'longitude' => trim((string) ($_POST['longitude'] ?? '')),
            ]);
            Session::flash('success', 'Fasilitas desa berhasil ditambahkan.');
        }
        $this->redirect('/admin/officials');
    }

    public function deleteFacility(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new FacilityModel())->delete($id);
            Session::flash('success', 'Fasilitas desa dihapus.');
        }
        $this->redirect('/admin/officials');
    }

    public function updateOfficial(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($id > 0 && $name !== '') {
            (new OfficialModel())->update($id, [
                'name' => $name,
                'position' => trim((string) ($_POST['position'] ?? '')),
                'level' => $_POST['level'] ?? 'desa',
                'gender' => $_POST['gender'] ?? 'L',
                'education' => trim((string) ($_POST['education'] ?? 'SLTA')),
                'status' => trim((string) ($_POST['status'] ?? 'Aktif')),
            ]);
            Session::flash('success', "Data aparat '{$name}' diperbarui.");
        }
        $this->redirect('/admin/officials');
    }

    public function updateFacility(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($id > 0 && $name !== '') {
            (new FacilityModel())->update($id, [
                'category' => $_POST['category'] ?? 'pemerintahan',
                'sub_type' => trim((string) ($_POST['sub_type'] ?? 'Umum')),
                'name' => $name,
                'quantity' => (int) ($_POST['quantity'] ?? 1),
                'condition_note' => trim((string) ($_POST['condition_note'] ?? 'Baik')),
            ]);
            Session::flash('success', "Fasilitas '{$name}' diperbarui.");
        }
        $this->redirect('/admin/officials');
    }
}