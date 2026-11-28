<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ActivityModel;
use App\Models\FacilityModel;
use App\Models\LandUseModel;
use App\Models\MessageModel;
use App\Models\OfficialModel;
use App\Models\PotentialModel;
use App\Models\SettingModel;
use App\Models\StatisticModel;

final class AiAssistantService
{
    private const OUT_OF_SCOPE_MSG = 'Maaf tapi saya hanya dapat menjawab pertanyaan seputar tentang desa marga mulya.';

    public function answer(string $question): array
    {
        $raw = trim($question);
        $q = mb_strtolower($raw);

        if ($q === '') {
            return [
                'answer' => 'Halo! Saya **TIMO** (The Timor Deer), asisten virtual resmi **Desa Marga Mulya**. Silakan ajukan pertanyaan seputar profil, penduduk, wisata, UMKM, kegiatan, indeks Kemendes, atau pelacakan tiket aspirasi desa.',
                'links' => [['label' => 'Lihat Profil Desa', 'url' => '/profil-desa']],
            ];
        }

        // 1. Cek langsung jika pengguna mengetikkan Kode Tiket (misal: EQ-2026-001)
        if (preg_match('/\b(EQ-\d{4}-[A-Z0-9]+)\b/i', $raw, $m)) {
            $ticketCode = strtoupper($m[1]);
            $ticket = (new MessageModel())->findByTicket($ticketCode);
            if ($ticket) {
                $replyInfo = !empty($ticket['admin_reply'])
                    ? "\n**Tanggapan Admin:** {$ticket['admin_reply']}"
                    : "\nBelum ada tanggapan tertulis dari Admin.";
                return [
                    'answer' => "Hasil pelacakan tiket **{$ticket['ticket_code']}**:\n• **Subjek:** {$ticket['subject']}\n• **Status:** " . strtoupper($ticket['status']) . $replyInfo,
                    'links' => [['label' => 'Detail Pelacakan Tiket', 'url' => '/#lacak-tiket?ticket=' . urlencode($ticketCode)]],
                ];
            }
            return [
                'answer' => "Tiket dengan kode **{$ticketCode}** tidak ditemukan dalam data pengaduan Desa Marga Mulya.",
                'links' => [['label' => 'Buka Halaman Kontak', 'url' => '/kontak']],
            ];
        }

        // 2. Sapaan singkat atau menanyakan identitas TIMO (tanpa pertanyaan di luar topik)
        if (preg_match('/^(halo|hai|hi|hey|selamat (pagi|siang|sore|malam)|assalamualaikum|permisi|timo|siapa kamu|kamu siapa|terima kasih|makasih|thanks|help|bantuan)[!?. ]*$/u', $q)) {
            return [
                'answer' => 'Halo! Saya **TIMO** (*The Timor Deer*), asisten virtual resmi **Desa Marga Mulya, Kec. Mauk, Kab. Tangerang**. Ada informasi seputar Desa Marga Mulya yang bisa TIMO bantu?',
                'links' => [
                    ['label' => 'Profil Desa', 'url' => '/profil-desa'],
                    ['label' => 'Wisata & UMKM', 'url' => '/potensi-desa'],
                    ['label' => 'Informasi Statistik', 'url' => '/informasi-desa'],
                ],
            ];
        }

        $settings   = (new SettingModel())->getAllAsMap();
        $potentials = (new PotentialModel())->published();
        $activities = (new ActivityModel())->published(null, 10);
        $facilities = (new FacilityModel())->all();
        $stats      = (new StatisticModel())->getGroupedByDomain();
        $officials  = (new OfficialModel())->all();
        $landUses   = (new LandUseModel())->all();
        $msgStats   = (new MessageModel())->getTicketStatistics();

        // 3. Pencocokan spesifik nama Wisata / Budaya / UMKM / Kegiatan di database
        foreach ($potentials as $p) {
            $words = array_filter(
                preg_split('/[\s,\-\/&]+/', mb_strtolower($p['title'])) ?: [],
                static fn ($w) => mb_strlen($w) >= 5 && !in_array($w, ['wisata', 'produk', 'warga', 'desa', 'marga', 'mulya', 'lokal', 'tradisional', 'pedesaan'], true)
            );
            foreach ($words as $w) {
                if (str_contains($q, $w)) {
                    $waLine = !empty($p['contact_wa']) ? "\n• **Kontak WA:** +{$p['contact_wa']}" : '';
                    return [
                        'answer' => "**{$p['title']}** (*" . strtoupper($p['type']) . "* — {$settings['nama_desa']}):\n{$p['description']}\n• **Lokasi:** {$p['address_location']}\n• **Harga/Tiket:** {$p['price_info']}{$waLine}",
                        'links' => [['label' => 'Lihat di Halaman Wisata & UMKM', 'url' => '/potensi-desa?type=' . urlencode($p['type'])]],
                    ];
                }
            }
        }

        // 4. Sistem skor topik seputar Desa Marga Mulya (agar pertanyaan acak di luar desa ditolak akurat)
        $topics = [
            'wisata_budaya' => '/\b(wisata|pantai|madhato|madatho|mangrove|bakau|bebulak|pemancingan|budaya|kesenian|seni|sedekah laut|rebana|marawis|pencak silat|syuting|oleh-oleh|rekreasi)\b/u',
            'umkm'          => '/\b(umkm|produk lokal|kerajinan|daur ulang|kerupuk|rebon|terasi|bandeng|ikan asin|pkk|beli produk|pesan produk)\b/u',
            'geografis'     => '/\b(geografis|luas wilayah|luas desa|batas wilayah|batas utara|batas timur|batas selatan|batas barat|penggunaan lahan|sawah|tambak|peta|koordinat|letak|dimana desa|lokasi desa)\b/u',
            'pemerintahan'  => '/\b(kepala desa|kades|sekdes|aparat|perangkat desa|pemerintahan|camat|kecamatan|rt|rw|linmas|pos kamling|pos polisi|balai desa|kantor desa|kode wilayah)\b/u',
            'kependudukan'  => '/\b(penduduk|warga|jiwa|kepala keluarga|jumlah kk|laki-laki|perempuan|tenaga kerja|pencari kerja|mata pencaharian|profesi|pekerjaan warga|nelayan|petani|pernikahan|perceraian|demografi)\b/u',
            'agama'         => '/\b(agama|pemeluk|masjid|mushola|gereja|tempat ibadah|fasilitas ibadah)\b/u',
            'pendidikan'    => '/\b(pendidikan|sekolah|sd|mi|smp|sltp|mts|smk|sma|slta|guru|murid|siswa|ruang kelas|kursus|paket a|paket b|paket c)\b/u',
            'kesehatan'     => '/\b(kesehatan|sehat|posyandu|puskesmas|pustu|dokter|bidan|perawat|apotek|imunisasi|gizi|balita|air bersih|jamban|sanitasi|rumah layak|rtlh|kb|bahan bakar)\b/u',
            'pertanian'     => '/\b(pertanian|tani|panen|padi|jagung|ketela|sayuran|buah|irigasi|kelompok tani|gapoktan|peternakan|ternak|sapi|kerbau|kambing|domba|ayam|itik|bebek|puyuh)\b/u',
            'ekonomi'       => '/\b(ekonomi|industri|koperasi|kud|bpr|bank|pasar|tpi|pelelangan ikan|pbb|pajak|listrik|pln)\b/u',
            'infrastruktur' => '/\b(infrastruktur|jalan desa|jalan kabupaten|kondisi jalan|permukaan jalan|aspal|beton|cor|makadam|sirtu|jalan tanah|jalan rusak)\b/u',
            'kemendes'      => '/\b(kemendes|pdtt|indeks desa|idm|status desa|unggul|mandiri|maju|masalah desa|masalah prioritas|abrasi)\b/u',
            'kegiatan'      => '/\b(kegiatan|agenda|jadwal|acara|organisasi|karang taruna|kerja bakti|tanam mangrove|bersih pantai|berita desa)\b/u',
            'visi_misi'     => '/\b(visi|misi|tujuan desa|profil desa|tentang desa|marga mulya|sejarah desa|slogan|tagline)\b/u',
            'kontak_aduan'  => '/\b(kontak|alamat kantor|jam layanan|telepon|email desa|lapor|aduan|pengaduan|keluhan|aspirasi|tiket|lacak|usulan data|ubah data)\b/u',
        ];

        $bestTopic = null;
        $bestScore = 0;
        foreach ($topics as $key => $pattern) {
            if (preg_match_all($pattern, $q, $matches)) {
                $score = count($matches[0]);
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestTopic = $key;
                }
            }
        }

        // 5. Jika tidak cocok dengan topik Desa Marga Mulya sama sekali -> Tolak tegas!
        if ($bestTopic === null) {
            return [
                'answer' => self::OUT_OF_SCOPE_MSG,
                'links' => [
                    ['label' => 'Lihat Profil Desa', 'url' => '/profil-desa'],
                    ['label' => 'Statistik Desa', 'url' => '/informasi-desa'],
                    ['label' => 'Wisata & UMKM', 'url' => '/potensi-desa'],
                ],
            ];
        }

        // 6. Susun jawaban akurat & hidup langsung dari database MySQL
        return match ($bestTopic) {
            'wisata_budaya' => $this->buildPotentialsResponse($potentials, ['wisata', 'budaya'], "Destinasi wisata & budaya unggulan **{$settings['nama_desa']}**:", 'Buka Halaman Wisata & Budaya', '/potensi-desa?type=wisata'),
            'umkm'          => $this->buildPotentialsResponse($potentials, ['umkm'], "Produk **UMKM Lokal {$settings['nama_desa']}** (dapat dipesan langsung via WhatsApp):", 'Lihat Etalase UMKM', '/potensi-desa?type=umkm'),
            'geografis'     => $this->buildGeografisResponse($settings, $landUses),
            'pemerintahan'  => $this->buildPemerintahanResponse($settings, $officials, $facilities),
            'kependudukan'  => $this->buildStatsDomainResponse($stats, 'kependudukan', "Data **Kependudukan & Tenaga Kerja {$settings['nama_desa']}**:"),
            'agama'         => $this->buildAgamaResponse($stats, $facilities, $settings['nama_desa']),
            'pendidikan'    => $this->buildFacilityAndStatsResponse($facilities, $stats, 'pendidikan', "Data **Pendidikan {$settings['nama_desa']}**:"),
            'kesehatan'     => $this->buildFacilityAndStatsResponse($facilities, $stats, 'kesehatan', "Data **Kesehatan & Sanitasi {$settings['nama_desa']}**:"),
            'pertanian'     => $this->buildPertanianResponse($stats, $settings['nama_desa']),
            'ekonomi'       => $this->buildFacilityAndStatsResponse($facilities, $stats, 'ekonomi', "Data **Ekonomi, Pasar & Koperasi {$settings['nama_desa']}**:"),
            'infrastruktur' => $this->buildStatsDomainResponse($stats, 'infrastruktur', "Data **Infrastruktur Jalan {$settings['nama_desa']}**:"),
            'kemendes'      => $this->buildKemendesResponse($stats, $settings['nama_desa']),
            'kegiatan'      => $this->buildKegiatanResponse($activities, $settings['nama_desa']),
            'visi_misi'     => [
                'answer' => "**{$settings['nama_desa']}** (*{$settings['kecamatan']}, {$settings['kabupaten']}*)\n• **Tagline:** {$settings['tagline']}\n• **Visi:** {$settings['visi']}\n• **Misi:**\n{$settings['misi']}",
                'links' => [['label' => 'Baca Profil Lengkap', 'url' => '/profil-desa']],
            ],
            'kontak_aduan'  => [
                'answer' => "**Layanan Kontak & Aspirasi {$settings['nama_desa']}:**\n• **Alamat:** {$settings['alamat_kantor']}\n• **Telepon/WA:** {$settings['telepon_desa']}\n• **Jam Layanan:** {$settings['jam_layanan']}\n• **Statistik Tiket:** {$msgStats['total']} total laporan ({$msgStats['selesai']} selesai, {$msgStats['diproses']} diproses, {$msgStats['baru']} baru).\nAnda dapat melapor atau mengusulkan pembaruan data di Halaman Kontak.",
                'links' => [
                    ['label' => 'Kirim Aspirasi / Usulan Data', 'url' => '/kontak'],
                    ['label' => 'Lacak Tiket di Beranda', 'url' => '/#lacak-tiket'],
                ],
            ],
            default => ['answer' => self::OUT_OF_SCOPE_MSG, 'links' => []],
        };
    }

    private function buildPotentialsResponse(array $potentials, array $types, string $header, string $linkLabel, string $linkUrl): array
    {
        $items = array_filter($potentials, static fn ($p) => in_array($p['type'], $types, true));
        $lines = array_map(static fn ($p) => "• **{$p['title']}** ({$p['price_info']}) — {$p['address_location']}", array_slice($items, 0, 6));
        return [
            'answer' => $header . "\n" . implode("\n", $lines),
            'links' => [['label' => $linkLabel, 'url' => $linkUrl]],
        ];
    }

    private function buildGeografisResponse(array $settings, array $landUses): array
    {
        $lahan = array_map(static fn ($l) => "• {$l['category_name']}: {$l['area_hectares']} Ha", array_slice($landUses, 0, 5));
        return [
            'answer' => "**Kondisi Geografis {$settings['nama_desa']}** ({$settings['kecamatan']}, {$settings['kabupaten']}):\n• **Luas Wilayah:** {$settings['luas_wilayah']}\n• **Batas Utara:** {$settings['batas_utara']}\n• **Batas Timur:** {$settings['batas_timur']}\n• **Batas Selatan:** {$settings['batas_selatan']}\n• **Batas Barat:** {$settings['batas_barat']}\n**Penggunaan Lahan Utama:**\n" . implode("\n", $lahan),
            'links' => [['label' => 'Lihat Peta Satelit & Geografis', 'url' => '/profil-desa']],
        ];
    }

    private function buildPemerintahanResponse(array $settings, array $officials, array $facilities): array
    {
        $desaOfficials = array_filter($officials, static fn ($o) => $o['level'] === 'desa');
        $lines = array_map(static fn ($o) => "• **{$o['position']}:** {$o['name']}", array_slice($desaOfficials, 0, 6));
        $sec = array_filter($facilities, static fn ($f) => in_array($f['category'], ['pemerintahan', 'keamanan'], true));
        $facLines = array_map(static fn ($f) => "• {$f['name']} ({$f['quantity']} unit)", array_slice($sec, 0, 4));

        return [
            'answer' => "**Pemerintahan {$settings['nama_desa']}** ({$settings['jumlah_rw']} RW / {$settings['jumlah_rt']} RT):\n" . implode("\n", $lines) . "\n**Fasilitas Pemerintahan & Keamanan:**\n" . implode("\n", $facLines),
            'links' => [['label' => 'Lihat Struktur Aparat', 'url' => '/profil-desa']],
        ];
    }

    private function buildStatsDomainResponse(array $stats, string $domain, string $header): array
    {
        $groups = $stats[$domain] ?? [];
        $lines = [];
        foreach ($groups as $subGroup => $items) {
            $lines[] = "**{$subGroup}:**";
            foreach (array_slice($items, 0, 4) as $row) {
                $val = number_format((float) $row['value_number'], fmod((float) $row['value_number'], 1.0) > 0 ? 1 : 0, ',', '.');
                $lines[] = "• {$row['label']}: {$val} {$row['unit']}";
            }
        }
        return [
            'answer' => $header . "\n" . implode("\n", array_slice($lines, 0, 12)),
            'links' => [['label' => 'Buka Grafik & Data Lengkap', 'url' => '/informasi-desa']],
        ];
    }

    private function buildAgamaResponse(array $stats, array $facilities, string $namaDesa): array
    {
        $agama = $stats['agama']['Pemeluk Agama'] ?? [];
        $lines = array_map(static fn ($s) => "• {$s['label']}: " . number_format((float) $s['value_number'], 0, ',', '.') . " {$s['unit']}", $agama);
        $ibadah = array_filter($facilities, static fn ($f) => $f['category'] === 'ibadah');
        $fLines = array_map(static fn ($f) => "• {$f['sub_type']}: {$f['quantity']} unit", $ibadah);
        return [
            'answer' => "Data statistik kependudukan beragama & fasilitas ibadah **{$namaDesa}**:\n" . implode("\n", $lines) . "\n**Fasilitas Ibadah:**\n" . implode("\n", $fLines),
            'links' => [['label' => 'Lihat Detail di Informasi Desa', 'url' => '/informasi-desa']],
        ];
    }

    private function buildFacilityAndStatsResponse(array $facilities, array $stats, string $domain, string $header): array
    {
        $facs = array_filter($facilities, static fn ($f) => $f['category'] === $domain);
        $lines = array_map(static fn ($f) => "• {$f['name']} ({$f['quantity']} unit — {$f['condition_note']})", array_slice($facs, 0, 4));
        $statGroups = $stats[$domain] ?? [];
        foreach ($statGroups as $items) {
            foreach (array_slice($items, 0, 4) as $s) {
                $val = number_format((float) $s['value_number'], fmod((float) $s['value_number'], 1.0) > 0 ? 1 : 0, ',', '.');
                $lines[] = "• {$s['label']}: **{$val} {$s['unit']}**";
            }
        }
        return [
            'answer' => $header . "\n" . implode("\n", array_slice($lines, 0, 10)),
            'links' => [['label' => 'Lihat Statistik Lengkap', 'url' => '/informasi-desa']],
        ];
    }

    private function buildPertanianResponse(array $stats, string $namaDesa): array
    {
        $tani = $stats['pertanian']['Produksi Tanaman'] ?? [];
        $ternak = array_merge($stats['peternakan']['Ternak Besar'] ?? [], $stats['peternakan']['Unggas'] ?? []);
        $lines = array_map(static fn ($s) => "• {$s['label']}: **{$s['value_number']} {$s['unit']}**", array_slice($tani, 0, 4));
        foreach (array_slice($ternak, 0, 4) as $t) {
            $lines[] = "• Ternak {$t['label']}: **" . number_format((float) $t['value_number'], 0, ',', '.') . " {$t['unit']}**";
        }
        return [
            'answer' => "Data **Pertanian & Peternakan {$namaDesa}**:\n" . implode("\n", $lines),
            'links' => [['label' => 'Lihat Grafik Pertanian', 'url' => '/informasi-desa']],
        ];
    }

    private function buildKemendesResponse(array $stats, string $namaDesa): array
    {
        $score = $stats['indeks_desa']['Skor Komposit Kemendes'][0]['value_number'] ?? '73.53';
        $dims  = $stats['indeks_desa']['6 Dimensi Indeks Desa'] ?? [];
        $probs = $stats['masalah_desa']['Masalah Prioritas Desa'] ?? [];
        $dLines = array_map(static fn ($d) => "• {$d['label']}: **{$d['value_number']}%**", array_slice($dims, 0, 3));
        $pLines = array_map(static fn ($p) => "• {$p['label']}: **{$p['value_number']} {$p['unit']}**", array_slice($probs, 0, 4));

        return [
            'answer' => "Berdasarkan standar **Kemendes PDTT**, **{$namaDesa}** berstatus **Desa Maju** (Skor: **{$score}**).\n**Capaian Dimensi:**\n" . implode("\n", $dLines) . "\n**Masalah Prioritas Penanganan:**\n" . implode("\n", $pLines),
            'links' => [['label' => 'Lihat Output Kemendes & Masalah', 'url' => '/informasi-desa']],
        ];
    }

    private function buildKegiatanResponse(array $activities, string $namaDesa): array
    {
        $lines = array_map(static fn ($a) => "• **{$a['title']}** ({$a['organization_name']} — {$a['schedule_info']})", array_slice($activities, 0, 5));
        return [
            'answer' => "Agenda & kegiatan rutin masyarakat **{$namaDesa}**:\n" . implode("\n", $lines),
            'links' => [['label' => 'Lihat Semua Agenda & Kegiatan', 'url' => '/kegiatan']],
        ];
    }

    private function answerEnglish(string $question): array
    {
        $raw = trim($question);
        $q = mb_strtolower($raw);

        if ($q === '') {
            return [
                'answer' => 'Hello! I am **TIMO** (The Timor Deer), the official virtual assistant of **Desa Marga Mulya**. Ask me about village tourism, MSMEs, demographics, Kemendes index, activities, or ticket tracking.',
                'links' => [['label' => 'View Village Profile', 'url' => '/profil-desa']],
            ];
        }

        if (preg_match('/\b(EQ-\d{4}-[A-Z0-9]+)\b/i', $raw, $m)) {
            $ticketCode = strtoupper($m[1]);
            $ticket = (new MessageModel())->findByTicket($ticketCode);
            if ($ticket) {
                $reply = !empty($ticket['admin_reply']) ? "\n**Admin Reply:** {$ticket['admin_reply']}" : '';
                return [
                    'answer' => "Ticket tracking result **{$ticket['ticket_code']}**:\n• **Subject:** {$ticket['subject']}\n• **Status:** " . strtoupper($ticket['status']) . $reply,
                    'links' => [['label' => 'Track Ticket Details', 'url' => '/#lacak-tiket?ticket=' . urlencode($ticketCode)]],
                ];
            }
            return ['answer' => "Ticket **{$ticketCode}** was not found in Desa Marga Mulya records.", 'links' => [['label' => 'Open Contact Page', 'url' => '/kontak']]];
        }

        if (preg_match('/^(hello|hi|hey|halo|hai|good morning|good afternoon|who are you|timo|thanks|thank you|help)[!?. ]*$/u', $q)) {
            return [
                'answer' => 'Hello! I am **TIMO** (*The Timor Deer*), the official virtual assistant of **Desa Marga Mulya, Mauk District, Tangerang Regency**. How can I help you explore our village?',
                'links' => [
                    ['label' => 'Village Profile', 'url' => '/profil-desa'],
                    ['label' => 'Tourism & MSME', 'url' => '/potensi-desa'],
                    ['label' => 'Village Statistics', 'url' => '/informasi-desa'],
                ],
            ];
        }

        $settings = (new SettingModel())->getAllAsMap();
        $potentials = (new PotentialModel())->published();
        $activities = (new ActivityModel())->published(null, 6);
        $stats = (new StatisticModel())->getGroupedByDomain();
        $officials = (new OfficialModel())->all('desa');
        $msgStats = (new MessageModel())->getTicketStatistics();

        if (preg_match('/\b(tourism|wisata|beach|pantai|madhato|madatho|mangrove|bebulak|culture|budaya|art|film|fishing)\b/u', $q)) {
            $items = array_filter($potentials, static fn ($p) => in_array($p['type'], ['wisata', 'budaya'], true));
            $lines = array_map(static fn ($p) => "• **{$p['title']}** ({$p['price_info']}) — {$p['address_location']}", array_slice($items, 0, 6));
            return ['answer' => "Featured **Tourism & Cultural Heritage** of {$settings['nama_desa']}:\n" . implode("\n", $lines), 'links' => [['label' => 'Explore Tourism & Culture', 'url' => '/potensi-desa?type=wisata']]];
        }

        if (preg_match('/\b(msme|umkm|product|produk|craft|snack|kerupuk|terasi|bandeng|pkk|recycle|shop|order)\b/u', $q)) {
            $items = array_filter($potentials, static fn ($p) => $p['type'] === 'umkm');
            $lines = array_map(static fn ($p) => "• **{$p['title']}** ({$p['price_info']})", array_slice($items, 0, 6));
            return ['answer' => "Local **MSME Products** from {$settings['nama_desa']} (order directly via WhatsApp):\n" . implode("\n", $lines), 'links' => [['label' => 'Open MSME Showcase', 'url' => '/potensi-desa?type=umkm']]];
        }

        if (preg_match('/\b(population|penduduk|people|demographic|household|kk|area|luas|geography|geografis|border|batas|village|marga mulya)\b/u', $q)) {
            $demo = $stats['kependudukan']['Demografi Dasar'] ?? [];
            $lines = array_map(static fn ($s) => "• {$s['label']}: " . number_format((float) $s['value_number'], 0, '.', ','), $demo);
            return ['answer' => "**{$settings['nama_desa']} Overview:**\n• Total Area: {$settings['luas_wilayah']}\n• Administration: {$settings['jumlah_rw']} RW / {$settings['jumlah_rt']} RT\n" . implode("\n", $lines), 'links' => [['label' => 'View Full Statistics', 'url' => '/informasi-desa']]];
        }

        if (preg_match('/\b(kemendes|index|indeks|status|problem|masalah|abrasion|abrasi|road|jalan|health|posyandu|education|school|sekolah)\b/u', $q)) {
            $score = $stats['indeks_desa']['Skor Komposit Kemendes'][0]['value_number'] ?? '73.53';
            return ['answer' => "According to **Kemendes PDTT**, {$settings['nama_desa']} holds **Advanced Village (Desa Maju)** status with an index score of **{$score}/100**. Full problem indicators and sector data are available in Village Info.", 'links' => [['label' => 'View Kemendes & Problem Stats', 'url' => '/informasi-desa']]];
        }

        if (preg_match('/\b(activity|activities|schedule|jadwal|kegiatan|event|organization|posyandu|pkk)\b/u', $q)) {
            $lines = array_map(static fn ($a) => "• **{$a['title']}** ({$a['schedule_info']})", array_slice($activities, 0, 5));
            return ['answer' => "Routine **Activities & Organizations** in {$settings['nama_desa']}:\n" . implode("\n", $lines), 'links' => [['label' => 'View All Activities', 'url' => '/kegiatan']]];
        }

        if (preg_match('/\b(head|kades|official|aparat|contact|kontak|address|alamat|phone|ticket|tiket|report|complaint|aspiration)\b/u', $q)) {
            $kades = $officials[0]['name'] ?? 'Village Head';
            return ['answer' => "**{$settings['nama_desa']}** is led by **{$kades}**.\n• Office: {$settings['alamat_kantor']}\n• Phone: {$settings['telepon_desa']}\n• Total Tickets: {$msgStats['total']} ({$msgStats['selesai']} completed).", 'links' => [['label' => 'Submit Aspiration / Contact', 'url' => '/kontak']]];
        }

        return [
            'answer' => 'Sorry, I can only answer questions about Desa Marga Mulya.',
            'links' => [
                ['label' => 'Village Profile', 'url' => '/profil-desa'],
                ['label' => 'Village Info', 'url' => '/informasi-desa'],
                ['label' => 'Tourism & MSME', 'url' => '/potensi-desa'],
            ],
        ];
    }
}