<?php
use App\Core\Security;
$badgeStyles = [
    'wisata' => ['label' => 'Wisata Desa', 'class' => 'bg-sky-100 text-sky-800 border border-sky-200'],
    'umkm'   => ['label' => 'UMKM Lokal',  'class' => 'bg-amber-100 text-amber-800 border border-amber-200'],
    'budaya' => ['label' => 'Budaya & Seni', 'class' => 'bg-purple-100 text-purple-800 border border-purple-200'],
];
$catLabels = [
    'layanan_umum'  => 'Layanan Umum',
    'infrastruktur' => 'Infrastruktur',
    'usulan_data'   => 'Usulan Data',
    'wisata_umkm'   => 'Wisata & UMKM',
    'lingkungan'    => 'Lingkungan',
    'saran'         => 'Saran',
];
$totalTiket = (int) ($ticketStats['total'] ?? 0);
$selesaiTiket = (int) ($ticketStats['selesai'] ?? 0);
$persenSelesai = $totalTiket > 0 ? round(($selesaiTiket / $totalTiket) * 100) : 0;
?>
<!-- 1. HERO BANNER: VIDEO (MODE TERANG) + MOTION GRADIENT (MODE GELAP) -->
<section class="relative overflow-hidden bg-slate-950 text-white py-12 sm:py-16 lg:py-20">
    <canvas id="hero-motion-bg" aria-hidden="true"></canvas>
    <video id="hero-video-bg" autoplay muted loop playsinline preload="auto" poster="/assets/img/galeri-pantai.jpg" aria-hidden="true">
        <source src="/assets/video/hero-desa.mp4" type="video/mp4">
    </video>
    <div class="hero-motion-scrim absolute inset-0 bg-slate-950/40 pointer-events-none" aria-hidden="true"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
        <div class="lg:col-span-7 space-y-5 min-w-0">
            <span class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/25 text-emerald-100 text-xs font-semibold px-3.5 py-1.5 rounded-full">
                <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                <span>Portal Resmi <?= Security::e($settings['kecamatan'] ?? '') ?> • <?= Security::e($settings['kabupaten'] ?? '') ?></span>
            </span>

            <div>
                <p class="text-xs sm:text-sm font-bold uppercase tracking-widest text-amber-300 mb-1.5">Selamat Datang di Website Resmi</p>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight drop-shadow-sm">
                    <?= Security::e($settings['nama_desa'] ?? 'Desa Marga Mulya') ?>
                </h1>
                <p class="text-base sm:text-lg text-emerald-200 font-semibold mt-2">
                    <?= Security::e($settings['tagline'] ?? '') ?>
                </p>
            </div>

            <p class="text-sm sm:text-base text-white/85 max-w-xl leading-relaxed">
                <?= Security::e($settings['deskripsi_singkat'] ?? '') ?>
            </p>

            <div class="flex flex-col sm:flex-row gap-3 pt-1">
                <a href="/potensi-desa" class="w-full sm:w-auto text-center bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold px-6 py-3.5 rounded-xl shadow-lg transition">
                    Jelajahi Wisata &amp; UMKM
                </a>
                <a href="/informasi-desa" class="w-full sm:w-auto text-center bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/30 text-white font-semibold px-6 py-3.5 rounded-xl transition">
                    Data Statistik Desa
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 min-w-0">
            <div class="hero-glass-frame bg-slate-950/35 backdrop-blur-md border border-white/20 rounded-3xl p-4 sm:p-5 shadow-2xl space-y-3 sm:space-y-4">
                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="bg-white/10 hover:bg-white/15 border border-white/15 p-4 rounded-2xl transition min-w-0">
                        <div class="text-xl sm:text-2xl xl:text-3xl font-extrabold tracking-tight"><?= number_format($totalPenduduk, 0, ',', '.') ?></div>
                        <div class="text-xs text-emerald-100/90 mt-1">Total Penduduk (Jiwa)</div>
                    </div>
                    <div class="bg-white/10 hover:bg-white/15 border border-white/15 p-4 rounded-2xl transition min-w-0">
                        <div class="text-xl sm:text-2xl xl:text-3xl font-extrabold tracking-tight"><?= number_format($totalKK, 0, ',', '.') ?></div>
                        <div class="text-xs text-emerald-100/90 mt-1">Kepala Keluarga (KK)</div>
                    </div>
                    <?php
                        $luasRaw  = trim((string) ($settings['luas_wilayah'] ?? '-'));
                        $luasMain = $luasRaw;
                        $luasSub  = '';
                        if (preg_match('/^(.+?)\s*\((.+)\)$/', $luasRaw, $m)) {
                            $luasMain = trim($m[1]);
                            $luasSub  = ' (' . trim($m[2]) . ')';
                        }
                    ?>
                    <div class="bg-white/10 hover:bg-white/15 border border-white/15 p-4 rounded-2xl transition min-w-0">
                        <div class="text-xl sm:text-2xl xl:text-3xl font-extrabold tracking-tight whitespace-nowrap"><?= Security::e($luasMain) ?></div>
                        <div class="text-xs text-emerald-100/90 mt-1">Luas Wilayah<?= Security::e($luasSub) ?></div>
                    </div>
                    <div class="bg-white/10 hover:bg-white/15 border border-white/15 p-4 rounded-2xl transition min-w-0">
                        <div class="text-xl sm:text-2xl xl:text-3xl font-extrabold tracking-tight"><?= ($potentialCounts['wisata'] ?? 0) + ($potentialCounts['umkm'] ?? 0) + ($potentialCounts['budaya'] ?? 0) ?></div>
                        <div class="text-xs text-emerald-100/90 mt-1">Wisata, Budaya &amp; UMKM</div>
                    </div>
                </div>
                <div class="pt-2 border-t border-white/15 flex flex-wrap items-center justify-between gap-2 text-[11px] text-emerald-100/80 px-1">
                    <span>Kode Wilayah: 36.03.08.2008</span>
                    <span>Status: Desa Maju (Kemendes PDTT)</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 1B. WIDGET LIVE CLOCK & LIVE WEATHER DESA -->
<?php require dirname(__DIR__) . '/components/clock_weather_widget.php'; ?>

<!-- 2. LANDING BOARD INFO TERBARU (IMAGE SLIDER DINAMIS) -->
<?php if (!empty($landingSlides)): ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-12">
    <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Sorotan Visual Desa</span>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Papan Info Terbaru Desa Marga Mulya</h2>
        </div>
        <a href="/galeri" class="text-sm font-semibold text-emerald-700 hover:underline">Lihat Semua Galeri &rarr;</a>
    </div>

    <div id="landing-slider" class="landing-slider-wrap relative overflow-hidden rounded-3xl border border-slate-200 shadow-md bg-slate-900">
        <div id="landing-slider-track" class="flex transition-transform duration-500 ease-out">
            <?php foreach ($landingSlides as $slide): ?>
                <div class="w-full shrink-0 relative h-64 sm:h-80 lg:h-[400px]">
                    <img src="<?= Security::e($slide['image']) ?>" alt="<?= Security::e($slide['title']) ?>" class="w-full h-full object-cover">
                    <div class="landing-slide-overlay absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/45 to-transparent flex flex-col justify-end p-5 sm:p-8 lg:p-10">
                        <div class="max-w-2xl">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="text-[11px] font-bold uppercase px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-900">
                                    <?= Security::e($slide['badge']) ?>
                                </span>
                                <span class="text-xs text-slate-200 font-medium"><?= Security::e($slide['date']) ?></span>
                            </div>
                            <h3 class="text-lg sm:text-2xl lg:text-3xl font-extrabold text-white mb-1.5 leading-snug">
                                <?= Security::e($slide['title']) ?>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-200 line-clamp-2 mb-3">
                                <?= Security::e($slide['desc']) ?>
                            </p>
                            <a href="<?= Security::e($slide['url']) ?>" class="inline-block text-xs sm:text-sm font-bold text-amber-300 hover:text-amber-200">
                                Selengkapnya &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <button id="slider-prev" type="button" aria-label="Slide Sebelumnya" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-black/50 hover:bg-black/75 text-white flex items-center justify-center backdrop-blur border border-white/25 transition">
            &#10094;
        </button>
        <button id="slider-next" type="button" aria-label="Slide Berikutnya" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-black/50 hover:bg-black/75 text-white flex items-center justify-center backdrop-blur border border-white/25 transition">
            &#10095;
        </button>

        <div id="slider-dots" class="absolute bottom-4 right-5 flex items-center gap-2">
            <?php foreach ($landingSlides as $idx => $unused): ?>
                <button type="button" data-slide-to="<?= $idx ?>" aria-label="Ke slide <?= $idx + 1 ?>" class="slider-dot w-2.5 h-2.5 rounded-full transition-all <?= $idx === 0 ? 'bg-amber-400 w-6' : 'bg-white/50 hover:bg-white' ?>"></button>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 3. PUSAT ASPIRASI, STATISTIK TIKET & LACAK STATUS TIKET (RESPONSIF SEMUA DEVICE) -->
<section id="lacak-tiket" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 pb-2">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">
        <!-- KOLOM KIRI: BANNER ASPIRASI + TOMBOL AMAN + STATISTIK TIKET -->
        <div class="lg:col-span-7 min-w-0 cultural-card-corner bg-emerald-900 text-white rounded-3xl p-5 sm:p-8 shadow-sm flex flex-col justify-between gap-5 sm:gap-6">
            <div class="space-y-3.5 sm:space-y-4">
                <span class="inline-block text-[11px] sm:text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-white/15 border border-white/20 text-emerald-100">
                    Layanan Pengaduan &amp; Transparansi Publik
                </span>
                <h2 class="text-xl sm:text-3xl font-extrabold leading-snug">
                    Punya Aspirasi, Pertanyaan, atau Keluhan Infrastruktur?
                </h2>
                <p class="text-emerald-100 text-xs sm:text-sm max-w-2xl leading-relaxed">
                    Sampaikan langsung kepada Pemerintah <?= Security::e($settings['nama_desa'] ?? 'Desa Marga Mulya') ?> melalui layanan pengaduan online atau ajukan pembaruan data lapangan, lalu pantau progresnya dengan kode tiket.
                </p>
                <div class="pt-1">
                    <a href="/kontak" class="inline-flex items-center justify-center w-full sm:w-auto min-h-[46px] bg-amber-400 hover:bg-amber-300 active:scale-[0.99] text-slate-900 font-bold px-6 py-3 rounded-xl shadow-md transition">
                        Kirim Aspirasi Sekarang &rarr;
                    </a>
                </div>
            </div>

            <!-- STATISTIK LAPORAN TIKET ASPIRASI -->
            <div class="bg-black/20 border border-white/15 rounded-2xl p-4 sm:p-5 space-y-3.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-xs sm:text-sm font-bold text-white uppercase tracking-wide">Statistik Laporan Tiket Aspirasi</h3>
                    <span class="text-xs font-semibold text-amber-300"><?= $persenSelesai ?>% Selesai Ditangani</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
                    <div class="bg-white/10 rounded-xl p-3 text-center min-w-0">
                        <div class="text-xl sm:text-2xl font-extrabold"><?= (int) ($ticketStats['total'] ?? 0) ?></div>
                        <div class="text-[11px] text-emerald-100 truncate">Total Masuk</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-3 text-center min-w-0">
                        <div class="text-xl sm:text-2xl font-extrabold text-amber-300"><?= (int) ($ticketStats['baru'] ?? 0) ?></div>
                        <div class="text-[11px] text-emerald-100 truncate">Baru / Antre</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-3 text-center min-w-0">
                        <div class="text-xl sm:text-2xl font-extrabold text-sky-300"><?= (int) ($ticketStats['diproses'] ?? 0) ?></div>
                        <div class="text-[11px] text-emerald-100 truncate">Diproses</div>
                    </div>
                    <div class="bg-white/10 rounded-xl p-3 text-center min-w-0">
                        <div class="text-xl sm:text-2xl font-extrabold text-emerald-300"><?= (int) ($ticketStats['selesai'] ?? 0) ?></div>
                        <div class="text-[11px] text-emerald-100 truncate">Selesai</div>
                    </div>
                </div>

                <?php if (!empty($ticketStats['by_category'])): ?>
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 pt-1 text-[11px] sm:text-xs">
                        <span class="text-emerald-200 font-semibold">Per Kategori:</span>
                        <?php foreach ($ticketStats['by_category'] as $cat): ?>
                            <span class="bg-white/10 border border-white/15 px-2.5 py-1 rounded-full">
                                <?= Security::e($catLabels[$cat['category']] ?? ucfirst($cat['category'])) ?>: <strong><?= (int) $cat['total'] ?></strong>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- KOLOM KANAN: LACAK STATUS TIKET DI BERANDA + GRAFIK TIKET -->
        <div class="lg:col-span-5 min-w-0 bg-white border border-slate-200 rounded-3xl p-5 sm:p-6 shadow-sm flex flex-col justify-between gap-5">
            <div class="min-w-0">
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-1">Lacak Status Tiket Aspirasi</h3>
                <p class="text-xs text-slate-500 mb-3">Contoh kode tiket: <code class="bg-slate-100 px-1.5 py-0.5 rounded">EQ-2026-001</code></p>

                <form method="GET" action="/#lacak-tiket" class="flex flex-col sm:flex-row gap-2.5 mb-4">
                    <input type="text" name="ticket" value="<?= Security::e($ticketQuery) ?>" placeholder="Masukkan kode tiket..." class="w-full sm:flex-1 min-w-0 px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm">
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] bg-slate-800 hover:bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-bold shrink-0">Lacak Tiket</button>
                </form>

                <?php if ($trackedMessage): ?>
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm space-y-2 mb-4 min-w-0">
                        <div class="flex flex-wrap justify-between items-center gap-2">
                            <span class="font-extrabold text-slate-900"><?= Security::e($trackedMessage['ticket_code']) ?></span>
                            <span class="text-xs uppercase font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800"><?= Security::e($trackedMessage['status']) ?></span>
                        </div>
                        <div class="text-[11px] text-slate-500">Dikirim: <?= Security::e(date('d M Y, H:i', strtotime($trackedMessage['created_at']))) ?> WIB</div><div class="font-bold text-slate-800 break-words"><?= Security::e($trackedMessage['subject']) ?></div>
                        <?php if (!empty($trackedMessage['stat_label'])): ?>
                            <div class="text-xs bg-amber-50 border border-amber-200 p-2.5 rounded-lg text-amber-900 break-words">
                                <strong>Usulan Data:</strong> <?= Security::e($trackedMessage['stat_label']) ?> &rarr;
                                <strong><?= Security::e($trackedMessage['proposed_value']) ?> <?= Security::e($trackedMessage['stat_unit']) ?></strong>
                                (Status: <strong class="uppercase"><?= Security::e($trackedMessage['approval_status']) ?></strong>)
                            </div>
                        <?php endif; ?>
                        <p class="text-slate-600 text-xs break-words"><?= nl2br(Security::e($trackedMessage['message'])) ?></p>
                        <?php if (!empty($trackedMessage['attachment_url'])): ?>
                            <a href="<?= Security::e($trackedMessage['attachment_url']) ?>" target="_blank" class="inline-block pt-1"><img src="<?= Security::e($trackedMessage['attachment_url']) ?>" alt="Bukti" class="h-24 w-auto rounded-lg border border-slate-200 object-cover"></a>
                        <?php endif; ?>
                        <?php if (!empty($trackedMessage['admin_reply'])): ?>
                            <div class="pt-2 border-t border-slate-200 text-xs text-emerald-800 break-words">
                                <strong>Tanggapan Admin Desa:</strong><br><?= nl2br(Security::e($trackedMessage['admin_reply'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php elseif ($ticketQuery !== ''): ?>
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-3.5 py-2.5 rounded-xl mb-4 break-words">
                        Kode tiket <strong><?= Security::e($ticketQuery) ?></strong> tidak ditemukan. Periksa kembali penulisan kode tiket Anda.
                    </div>
                <?php endif; ?>
            </div>

            <div class="pt-3 border-t border-slate-100 min-w-0">
                <div class="text-xs font-bold text-slate-700 mb-2">Grafik Distribusi Status Tiket</div>
                <div class="relative w-full h-48 sm:h-52"><canvas id="chartTicketStats"></canvas></div>
            </div>
        </div>
    </div>
</section>

<!-- 4. WISATA, BUDAYA & UMKM LOKAL -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Wisata, Budaya &amp; UMKM Lokal</h2>
            <p class="text-sm sm:text-base text-slate-600 mt-1">Pilih kategori untuk membedakan destinasi wisata, seni budaya, dan produk UMKM warga.</p>
        </div>
        <a href="/potensi-desa" class="text-emerald-700 font-semibold hover:underline text-sm sm:text-base">Lihat Direktori Lengkap &rarr;</a>
    </div>

    <div class="flex flex-wrap gap-2 mb-6" id="home-potential-filters">
        <button type="button" data-home-filter="semua" class="home-filter-btn is-active px-4 py-2 rounded-full text-xs sm:text-sm font-semibold">Semua</button>
        <button type="button" data-home-filter="wisata" class="home-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold">Wisata (<?= (int) ($potentialCounts['wisata'] ?? 0) ?>)</button>
        <button type="button" data-home-filter="umkm" class="home-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold">UMKM (<?= (int) ($potentialCounts['umkm'] ?? 0) ?>)</button>
        <button type="button" data-home-filter="budaya" class="home-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold">Budaya (<?= (int) ($potentialCounts['budaya'] ?? 0) ?>)</button>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($featuredPotentials as $item): ?>
            <?php $badge = $badgeStyles[$item['type']] ?? $badgeStyles['wisata']; ?>
            <div data-home-card="<?= Security::e($item['type']) ?>" class="t-resize bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm flex flex-col">
                <img src="<?= Security::e($item['image_url']) ?>" alt="<?= Security::e($item['title']) ?>" class="w-full h-44 object-cover">
                <div class="p-5 flex-1 flex flex-col">
                    <span class="inline-block w-fit text-xs font-bold uppercase px-2.5 py-0.5 rounded-full mb-2 <?= $badge['class'] ?>">
                        <?= $badge['label'] ?>
                    </span>
                    <h3 class="font-bold text-lg text-slate-900 mb-2"><?= Security::e($item['title']) ?></h3>
                    <p class="text-sm text-slate-600 line-clamp-3 mb-4 flex-1"><?= Security::e($item['description']) ?></p>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="text-sm font-bold text-emerald-700"><?= Security::e($item['price_info']) ?></span>
                        <?php if (!empty($item['contact_wa'])): ?>
                            <?php $wa = preg_replace('/[^0-9]/', '', $item['contact_wa']); ?>
                            <a href="https://wa.me/<?= $wa ?>?text=Halo%20saya%20tertarik%20dengan%20<?= urlencode($item['title']) ?>" target="_blank" class="text-xs bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-2 rounded-lg font-semibold">
                                <?= $item['type'] === 'umkm' ? 'Pesan WA' : 'Hubungi WA' ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 5. AGENDA & KEGIATAN RUTIN DESA -->
<section class="bg-white border-y border-slate-200 py-12 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Agenda &amp; Kegiatan Rutin Desa</h2>
                <p class="text-sm sm:text-base text-slate-600 mt-1">Jadwal Posyandu, gerakan mangrove pesisir, PKK, dan kelompok tani.</p>
            </div>
            <a href="/kegiatan" class="text-emerald-700 font-semibold hover:underline text-sm sm:text-base">Semua Kegiatan &rarr;</a>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <?php foreach ($latestActivities as $act): ?>
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5">
                    <div class="text-xs font-semibold text-emerald-700 mb-1"><?= Security::e($act['organization_name']) ?></div>
                    <h3 class="font-bold text-slate-900 text-lg mb-2"><?= Security::e($act['title']) ?></h3>
                    <p class="text-xs text-amber-700 font-medium mb-3">Jadwal: <?= Security::e($act['schedule_info']) ?></p>
                    <p class="text-sm text-slate-600 line-clamp-3"><?= Security::e($act['content']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>