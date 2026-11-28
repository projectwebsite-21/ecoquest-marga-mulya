<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\StatisticModel;

final class StatisticController extends Controller
{
    public function index(): void
    {
        $domainFilter = (string) ($_GET['domain'] ?? 'semua');
        $model = new StatisticModel();
        $items = $domainFilter === 'semua' ? $model->all() : $model->byDomain($domainFilter);

        $this->view('admin/statistics/index', [
            'pageTitle' => 'Data Statistik Desa (B-I) — CMS',
            'activeAdmin' => 'statistics',
            'adminUser' => Session::get('admin_user'),
            'items' => $items,
            'domainFilter' => $domainFilter,
            'flashSuccess' => Session::flash('success'),
        ], 'layouts/admin_layout');
    }

    public function store(): void
    {
        $label = trim((string) ($_POST['label'] ?? ''));
        if ($label !== '') {
            (new StatisticModel())->create([
                'domain' => $_POST['domain'] ?? 'kependudukan',
                'sub_group' => trim((string) ($_POST['sub_group'] ?? 'Umum')),
                'label' => $label,
                'value_number' => (float) ($_POST['value_number'] ?? 0),
                'unit' => trim((string) ($_POST['unit'] ?? 'Orang')),
                'year' => (int) ($_POST['year'] ?? date('Y')),
            ]);
            Session::flash('success', 'Item statistik baru berhasil ditambahkan.');
        }
        $this->redirect('/admin/statistics');
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $val = (float) ($_POST['value_number'] ?? 0);
        $label = trim((string) ($_POST['label'] ?? ''));
        $unit = trim((string) ($_POST['unit'] ?? ''));
        if ($id > 0 && $label !== '') {
            (new StatisticModel())->updateValue($id, $val, $label, $unit);
            Session::flash('success', "Data '{$label}' berhasil diperbarui.");
        }
        $this->redirect('/admin/statistics?domain=' . urlencode((string) ($_POST['redirect_domain'] ?? 'semua')));
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new StatisticModel())->delete($id);
            Session::flash('success', 'Item statistik dihapus.');
        }
        $this->redirect('/admin/statistics');
    }

    public function exportCsv(): void
    {
        $rows = (new StatisticModel())->all();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="statistik-desa-marga-mulya.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Domain', 'Sub Grup', 'Label Indikator', 'Nilai', 'Satuan', 'Tahun']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['domain'], $r['sub_group'], $r['label'], $r['value_number'], $r['unit'], $r['year']]);
        }
        fclose($out);
    }
}