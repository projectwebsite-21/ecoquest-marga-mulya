<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Models\MessageModel;

final class MessageController extends Controller
{
    public function index(): void
    {
        $this->view('admin/messages/index', [
            'pageTitle' => 'Aspirasi & Verifikasi Data Warga — CMS',
            'activeAdmin' => 'messages',
            'adminUser' => Session::get('admin_user'),
            'messages' => (new MessageModel())->all(),
            'flashSuccess' => Session::flash('success'),
        ], 'layouts/admin_layout');
    }

    public function reply(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'diproses');
        $reply = trim((string) ($_POST['admin_reply'] ?? ''));

        if ($id > 0 && in_array($status, ['baru', 'diproses', 'selesai'], true)) {
            (new MessageModel())->updateReply($id, $status, $reply);
            Session::flash('success', 'Status dan balasan tiket warga berhasil disimpan.');
        }
        $this->redirect('/admin/messages');
    }

    public function approveData(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $reply = trim((string) ($_POST['admin_reply'] ?? ''));

        if ($id > 0 && (new MessageModel())->approveAndApply($id, $reply)) {
            Session::flash('success', 'Usulan disetujui! Data statistik di halaman publik otomatis diperbarui.');
        }
        $this->redirect('/admin/messages');
    }

    public function rejectData(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $reply = trim((string) ($_POST['admin_reply'] ?? ''));

        if ($id > 0) {
            (new MessageModel())->rejectProposal($id, $reply);
            Session::flash('success', 'Usulan pembaruan data ditolak. Data website tetap tidak berubah.');
        }
        $this->redirect('/admin/messages');
    }

    public function exportCsv(): void
    {
        $rows = (new MessageModel())->all();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan-aspirasi-marga-mulya.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Kode Tiket', 'Tanggal', 'Pengirim', 'Kontak', 'Kategori', 'Subjek', 'Isi Pesan', 'Status', 'Persetujuan Data', 'Tanggapan Admin']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['ticket_code'], $r['created_at'], $r['sender_name'], $r['sender_contact'],
                $r['category'], $r['subject'], $r['message'], $r['status'],
                $r['approval_status'] ?? 'none', $r['admin_reply'] ?? ''
            ]);
        }
        fclose($out);
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new MessageModel())->delete($id);
            Session::flash('success', 'Tiket pengaduan berhasil dihapus.');
        }
        $this->redirect('/admin/messages');
    }
}