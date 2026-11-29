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

        try {
            $evidenceImage = null;
            $file = $_FILES['evidence_file'] ?? null;

            if (is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK && !empty($file['tmp_name']) && is_uploaded_file($file['tmp_name'])) {
                if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
                    Session::flash('error', 'Ukuran gambar bukti lapangan maksimal 5 MB.');
                    $this->redirect('/kontak');
                }

                // Deteksi tipe gambar aman tanpa bergantung pada ekstensi fileinfo
                $mime = '';
                $imgInfo = @getimagesize($file['tmp_name']);
                if (is_array($imgInfo) && !empty($imgInfo['mime'])) {
                    $mime = (string) $imgInfo['mime'];
                } else {
                    $head = @file_get_contents($file['tmp_name'], false, null, 0, 12) ?: '';
                    if (str_starts_with($head, "\xFF\xD8\xFF")) {
                        $mime = 'image/jpeg';
                    } elseif (str_starts_with($head, "\x89PNG\r\n\x1A\n")) {
                        $mime = 'image/png';
                    } elseif (str_starts_with($head, 'RIFF') && substr($head, 8, 4) === 'WEBP') {
                        $mime = 'image/webp';
                    }
                }

                $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                if (!isset($extMap[$mime])) {
                    Session::flash('error', 'Format gambar bukti harus JPG, PNG, atau WEBP.');
                    $this->redirect('/kontak');
                }

                $cloudUrl = (new CloudinaryService())->uploadOrFallback($file, '');
                if ($cloudUrl !== '') {
                    $evidenceImage = $cloudUrl;
                } else {
                    $isVercel = (bool) app_env('VERCEL', false) || (bool) app_env('VERCEL_ENV', false);
                    $uploadDir = dirname(__DIR__, 3) . '/public/assets/uploads/evidence';
                    if (!$isVercel && (is_dir($uploadDir) || @mkdir($uploadDir, 0775, true)) && is_writable($uploadDir)) {
                        $filename = 'bukti-' . bin2hex(random_bytes(8)) . '.' . $extMap[$mime];
                        if (@move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) {
                            $evidenceImage = '/assets/uploads/evidence/' . $filename;
                        }
                    }

                    if ($evidenceImage === null) {
                        $rawBytes = @file_get_contents($file['tmp_name']);
                        if ($rawBytes !== false && strlen($rawBytes) <= 1800000) {
                            $evidenceImage = 'data:' . $mime . ';base64,' . base64_encode($rawBytes);
                        }
                    }
                }
            }

            $ticketCode = (new MessageModel())->create([
                'sender_name' => $name,
                'sender_contact' => $contact,
                'category' => $category,
                'target_statistic_id' => $targetStatId > 0 ? $targetStatId : null,
                'proposed_value' => $proposedValue,
                'subject' => $subject,
                'message' => $message,
                'evidence_image' => $evidenceImage,
            ]);

            $extraInfo = $category === 'usulan_data'
                ? ' Usulan perubahan data Anda akan diverifikasi terlebih dahulu oleh Admin Desa.'
                : '';

            Session::flash('success', "Pesan berhasil dikirim! Simpan Kode Tiket Anda: {$ticketCode}.{$extraInfo}");
            $this->redirect('/kontak?ticket=' . urlencode($ticketCode));
        } catch (\Throwable $e) {
            $detail = app_env('APP_DEBUG', false) ? ' (' . $e->getMessage() . ')' : '';
            Session::flash('error', 'Terjadi kendala saat menyimpan pesan Anda. Silakan coba lagi.' . $detail);
            $this->redirect('/kontak');
        }
    }
}