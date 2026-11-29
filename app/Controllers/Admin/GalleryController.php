<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\GalleryModel;
use App\Services\CloudinaryService;

final class GalleryController extends Controller
{
    public function index(): void
    {
        $this->view('admin/galleries/index', [
            'pageTitle' => 'Galeri Desa — CMS',
            'activeAdmin' => 'galleries',
            'adminUser' => Session::get('admin_user'),
            'galleries' => (new GalleryModel())->all(),
            'flashSuccess' => Session::flash('success'),
        ], 'layouts/admin_layout');
    }

    public function store(): void
    {
        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title !== '') {
            $manualUrl = trim((string) ($_POST['media_url'] ?? ''));
            $fallback = $manualUrl !== '' ? $manualUrl : '/assets/img/galeri-pantai.svg';
            $mediaUrl = (new CloudinaryService())->uploadOrFallback($_FILES['image_file'] ?? null, $fallback);

            (new GalleryModel())->create([
                'title' => $title,
                'category' => $_POST['category'] ?? 'kegiatan',
                'media_type' => 'image',
                'media_url' => $mediaUrl,
                'caption' => trim((string) ($_POST['caption'] ?? '')),
                'taken_at' => trim((string) ($_POST['taken_at'] ?? date('Y-m-d'))),
            ]);
            Session::flash('success', 'Dokumentasi galeri berhasil ditambahkan.');
        }
        $this->redirect('/admin/galleries');
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new GalleryModel())->delete($id);
            Session::flash('success', 'Foto galeri dihapus.');
        }
        $this->redirect('/admin/galleries');
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        if ($id > 0 && $title !== '') {
            $manualUrl = trim((string) ($_POST['media_url'] ?? ''));
            $fallback = $manualUrl !== '' ? $manualUrl : '/assets/img/galeri-pantai.jpg';
            $mediaUrl = (new CloudinaryService())->uploadOrFallback($_FILES['image_file'] ?? null, $fallback);

            (new GalleryModel())->update($id, [
                'title' => $title,
                'category' => $_POST['category'] ?? 'kegiatan',
                'media_url' => $mediaUrl,
                'caption' => trim((string) ($_POST['caption'] ?? '')),
                'taken_at' => trim((string) ($_POST['taken_at'] ?? date('Y-m-d'))),
            ]);
            Session::flash('success', "Foto galeri '{$title}' berhasil diperbarui.");
        }
        $this->redirect('/admin/galleries');
    }
}