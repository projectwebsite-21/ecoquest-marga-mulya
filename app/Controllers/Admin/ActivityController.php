<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\ActivityModel;
use App\Services\CloudinaryService;

final class ActivityController extends Controller
{
    public function index(): void
    {
        $this->view('admin/activities/index', [
            'pageTitle' => 'Organisasi & Kegiatan Rutin — CMS',
            'activeAdmin' => 'activities',
            'adminUser' => Session::get('admin_user'),
            'activities' => (new ActivityModel())->all(),
            'flashSuccess' => Session::flash('success'),
        ], 'layouts/admin_layout');
    }

    public function store(): void
    {
        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title !== '') {
            $manualUrl = trim((string) ($_POST['image_url'] ?? ''));
            $fallback = $manualUrl !== '' ? $manualUrl : '/assets/img/galeri-mangrove.svg';
            $imgUrl = (new CloudinaryService())->uploadOrFallback($_FILES['image_file'] ?? null, $fallback);

            (new ActivityModel())->create([
                'title' => $title,
                'category' => $_POST['category'] ?? 'kegiatan_rutin',
                'organization_name' => trim((string) ($_POST['organization_name'] ?? 'Pemerintah Desa')),
                'schedule_info' => trim((string) ($_POST['schedule_info'] ?? '-')),
                'event_date' => trim((string) ($_POST['event_date'] ?? date('Y-m-d'))),
                'content' => trim((string) ($_POST['content'] ?? '')),
                'image_url' => $imgUrl,
                'is_published' => true,
            ]);
            Session::flash('success', 'Agenda / Kegiatan desa berhasil dipublikasikan.');
        }
        $this->redirect('/admin/activities');
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new ActivityModel())->delete($id);
            Session::flash('success', 'Kegiatan dihapus.');
        }
        $this->redirect('/admin/activities');
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        if ($id > 0 && $title !== '') {
            $manualUrl = trim((string) ($_POST['image_url'] ?? ''));
            $fallback = $manualUrl !== '' ? $manualUrl : '/assets/img/galeri-mangrove.jpg';
            $imgUrl = (new CloudinaryService())->uploadOrFallback($_FILES['image_file'] ?? null, $fallback);

            (new ActivityModel())->update($id, [
                'title' => $title,
                'category' => $_POST['category'] ?? 'kegiatan_rutin',
                'organization_name' => trim((string) ($_POST['organization_name'] ?? 'Pemerintah Desa')),
                'schedule_info' => trim((string) ($_POST['schedule_info'] ?? '-')),
                'event_date' => trim((string) ($_POST['event_date'] ?? date('Y-m-d'))),
                'content' => trim((string) ($_POST['content'] ?? '')),
                'image_url' => $imgUrl,
                'is_published' => isset($_POST['is_published']),
            ]);
            Session::flash('success', "Kegiatan '{$title}' berhasil diperbarui.");
        }
        $this->redirect('/admin/activities');
    }
}