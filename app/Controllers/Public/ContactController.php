<?php

declare(strict_types=1);

namespace App\Controllers\Public;

use App\Core\Controller;
use App\Core\Session;
use App\Models\MessageModel;
use App\Models\SettingModel;
use App\Models\StatisticModel;
use App\Services\CloudinaryService;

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

        // Proses upload foto bukti lapangan (jika ada)
        $attachmentUrl = $this->handleEvidenceUpload($_FILES['attachment_file'] ?? null);

        $ticketCode = (new MessageModel())->create([
            'sender_name' => $name,
            'sender_contact' => $contact,
            'category' => $category,
            'target_statistic_id' => $targetStatId > 0 ? $targetStatId : null,
            'proposed_value' => $proposedValue,
            'subject' => $subject,
            'message' => $message,
            'attachment_url' => $attachmentUrl,
        ]);

        $extraInfo = $category === 'usulan_data'
            ? ' Usulan perubahan data Anda akan diverifikasi terlebih dahulu oleh Admin Desa.'
            : '';

        Session::flash('success', "Pesan berhasil dikirim! Simpan Kode Tiket Anda: {$ticketCode}.{$extraInfo}");
        $this->redirect('/kontak?ticket=' . urlencode($ticketCode));
    }

    private function handleEvidenceUpload(?array $file): ?string
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            Session::flash('error', 'Gagal mengunggah gambar bukti. Pastikan ukuran file maksimal 2 MB.');
            $this->redirect('/kontak');
        }
        if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
            Session::flash('error', 'Ukuran gambar bukti maksimal 2 MB.');
            $this->redirect('/kontak');
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        $imgInfo = $tmpPath !== '' ? @getimagesize($tmpPath) : false;
        $mime = is_array($imgInfo) ? ($imgInfo['mime'] ?? '') : '';
        $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        if (!isset($extMap[$mime])) {
            Session::flash('error', 'Format file tidak didukung. Gunakan gambar JPG, PNG, atau WEBP.');
            $this->redirect('/kontak');
        }

        // 1. Coba upload ke Cloudinary (jika dikonfigurasi di .env / Vercel)
        $cloudUrl = (new CloudinaryService())->uploadOrFallback($file, '');
        if ($cloudUrl !== '') {
            return $cloudUrl;
        }

        // 2. Jika di komputer lokal (Laragon writable), simpan aman ke public/uploads/evidence/
        $uploadDir = dirname(__DIR__, 3) . '/public/uploads/evidence';
        if ((is_dir($uploadDir) || @mkdir($uploadDir, 0755, true)) && is_writable($uploadDir)) {
            $filename = 'bukti_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extMap[$mime];
            if (@move_uploaded_file($tmpPath, $uploadDir . '/' . $filename)) {
                return '/uploads/evidence/' . $filename;
            }
        }

        // 3. Fallback serverless Vercel (tanpa Cloudinary): simpan data URI aman jika <= 450 KB
        $rawBytes = @file_get_contents($tmpPath);
        if ($rawBytes !== false && strlen($rawBytes) <= 450 * 1024) {
            return 'data:' . $mime . ';base64,' . base64_encode($rawBytes);
        }

        return null;
    }
}