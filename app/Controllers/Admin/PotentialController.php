<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\PotentialModel;
use App\Services\CloudinaryService;

final class PotentialController extends Controller
{
    public function index(): void
    {
        $typeFilter = (string) ($_GET['type'] ?? 'semua');
        $all = (new PotentialModel())->all();
        $potentials = $typeFilter === 'semua'
            ? $all
            : array_values(array_filter($all, static fn ($p) => $p['type'] === $typeFilter));

        $this->view('admin/potentials/index', [
            'pageTitle' => 'Budaya, Wisata & UMKM — CMS',
            'activeAdmin' => 'potentials',
            'adminUser' => Session::get('admin_user'),
            'potentials' => $potentials,
            'typeFilter' => $typeFilter,
            'flashSuccess' => Session::flash('success'),
        ], 'layouts/admin_layout');
    }

    public function store(): void
    {
        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title !== '') {
            $manualUrl = trim((string) ($_POST['image_url'] ?? ''));
            $fallback = $manualUrl !== '' ? $manualUrl : '/assets/img/placeholder.svg';
            $imgUrl = (new CloudinaryService())->uploadOrFallback($_FILES['image_file'] ?? null, $fallback);

            (new PotentialModel())->create([
                'type' => $_POST['type'] ?? 'umkm',
                'title' => $title,
                'description' => trim((string) ($_POST['description'] ?? '')),
                'price_info' => trim((string) ($_POST['price_info'] ?? '-')),
                'contact_wa' => trim((string) ($_POST['contact_wa'] ?? '')),
                'address_location' => trim((string) ($_POST['address_location'] ?? 'Desa Marga Mulya')),
                'latitude' => trim((string) ($_POST['latitude'] ?? '')),
                'longitude' => trim((string) ($_POST['longitude'] ?? '')),
                'image_url' => $imgUrl,
                'is_featured' => isset($_POST['is_featured']),
                'is_published' => true,
            ]);
            Session::flash('success', "Potensi '{$title}' berhasil ditambahkan.");
        }
        $this->redirect('/admin/potentials');
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        if ($id > 0 && $title !== '') {
            $manualUrl = trim((string) ($_POST['image_url'] ?? ''));
            $fallback = $manualUrl !== '' ? $manualUrl : '/assets/img/placeholder.svg';
            $imgUrl = (new CloudinaryService())->uploadOrFallback($_FILES['image_file'] ?? null, $fallback);

            (new PotentialModel())->update($id, [
                'type' => $_POST['type'] ?? 'umkm',
                'title' => $title,
                'description' => trim((string) ($_POST['description'] ?? '')),
                'price_info' => trim((string) ($_POST['price_info'] ?? '-')),
                'contact_wa' => trim((string) ($_POST['contact_wa'] ?? '')),
                'address_location' => trim((string) ($_POST['address_location'] ?? 'Desa Marga Mulya')),
                'image_url' => $imgUrl,
                'is_featured' => isset($_POST['is_featured']),
                'is_published' => isset($_POST['is_published']),
            ]);
            Session::flash('success', "Data '{$title}' berhasil diperbarui.");
        }
        $this->redirect('/admin/potentials');
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new PotentialModel())->delete($id);
            Session::flash('success', 'Item potensi berhasil dihapus.');
        }
        $this->redirect('/admin/potentials');
    }
}