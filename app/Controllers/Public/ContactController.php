<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Core\Session;
use App\Models\MessageModel;
use App\Models\SettingModel;
use App\Models\StatisticModel;

final class ContactController extends Controller
{
    public function index(): void
    {
        $settings = (new SettingModel())->getAllAsMap();
        $ticketCode = trim((string) ($_GET['ticket'] ?? ''));
        $trackedMessage = $ticketCode !== '' ? (new MessageModel())->findByTicket($ticketCode) : null;

        $this->view('public/contact', [
            'pageTitle' => 'Kontak & Aspirasi Warga — ' . ($settings['nama_desa'] ?? 'Desa Marga Mulya'),
            'activeMenu' => 'contact',
            'settings' => $settings,
            'statisticsList' => (new StatisticModel())->all(),
            'trackedMessage' => $trackedMessage,
            'ticketQuery' => $ticketCode,
            'flashSuccess' => Session::flash('success'),
            'flashError' => Session::flash('error'),
        ]);
    }

    public function store(): void
    {
        $name = trim((string) ($_POST['sender_name'] ?? ''));
        $contact = trim((string) ($_POST['sender_contact'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'layanan_umum'));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        $targetStatId = (int) ($_POST['target_statistic_id'] ?? 0);
        $proposedRaw = trim((string) ($_POST['proposed_value'] ?? ''));

        $allowedCategories = ['layanan_umum', 'infrastruktur', 'wisata_umkm', 'lingkungan', 'saran', 'usulan_data'];
        if (!in_array($category, $allowedCategories, true)) {
            $category = 'layanan_umum';
        }

        if ($name === '' || $contact === '' || $subject === '' || $message === '') {
            Session::flash('error', 'Mohon lengkapi seluruh kolom formulir sebelum mengirim pesan.');
            $this->redirect('/kontak');
        }

        $proposedValue = null;
        if ($category === 'usulan_data') {
            if ($targetStatId <= 0 || $proposedRaw === '' || !is_numeric($proposedRaw)) {
                Session::flash('error', 'Untuk Usulan Pembaruan Data, pilih item statistik dan masukkan angka usulan yang valid.');
                $this->redirect('/kontak');
            }
            $proposedValue = (float) $proposedRaw;
        } else {
            $targetStatId = 0;
        }

        $ticketCode = (new MessageModel())->create([
            'sender_name' => $name,
            'sender_contact' => $contact,
            'category' => $category,
            'target_statistic_id' => $targetStatId > 0 ? $targetStatId : null,
            'proposed_value' => $proposedValue,
            'subject' => $subject,
            'message' => $message,
        ]);

        $extraInfo = $category === 'usulan_data'
            ? ' Usulan perubahan data Anda akan diverifikasi terlebih dahulu oleh Admin Desa.'
            : '';

        Session::flash('success', "Pesan berhasil dikirim! Simpan Kode Tiket Anda: {$ticketCode}.{$extraInfo}");
        $this->redirect('/kontak?ticket=' . urlencode($ticketCode));
    }
}