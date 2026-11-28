<?php
use App\Core\Security;

$domainTitles = [
    'kependudukan' => 'C. Kependudukan & Angkatan Kerja',
    'agama' => 'D. Agama & Fasilitas Ibadah',
    'pendidikan' => 'E. Pendidikan Formal & Non-Formal',
    'kesehatan' => 'F. Kesehatan, Gizi & Sanitasi',
    'pertanian' => 'G. Pertanian & Pengairan',
    'peternakan' => 'G. Populasi Peternakan',
    'ekonomi' => 'H. Ekonomi, Industri & Pajak',
    'infrastruktur' => 'I. Infrastruktur Jalan Desa',
    'pemerintahan' => 'B. Keamanan & Administrasi Wilayah',
];

$kemendesScore = $groupedStats['indeks_desa']['Skor Komposit Kemendes'][0] ?? null;
$kemendesDims  = $groupedStats['indeks_desa']['6 Dimensi Indeks Desa'] ?? [];
$problemItems  = $groupedStats['masalah_desa']['Masalah Prioritas Desa'] ?? [];
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8 sm:space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-2">Informasi, Output Kemendes PDTT &amp; Statistik Desa</h1>
            <p class="text-sm sm:text-base text-slate-600">Pemetaan kemandirian desa berdasarkan <strong>6 Dimensi Indeks Desa (Kemendes PDTT)</strong>, indikator masalah prioritas, serta data sektoral A–I yang dikelola dinamis via CMS.</p>
        </div>
        <button type="button" onclick="window.print()" class="print:hidden w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-bold px-5 py-2.5 rounded-xl shadow-sm shrink-0">
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- RINGKASAN OUTPUT KEMENDES PDTT -->
    <div class="bg-gradient-to-r from-emerald-800 to-teal-700 text-white rounded-3xl p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <span class="inline-block bg-white/15 border border-white/25 text-xs font-bold uppercase px-3 py-1 rounded-full mb-3">
                    Standar Output Kemendes PDTT (Permendesa No. 9/2024)
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold">Status Indeks Desa: MAJU (Menuju Mandiri)</h2>
                <p class="text-sm text-emerald-100 mt-1 max-w-2xl">
                    Dimensi unggul berada pada <strong>Tata Kelola Pemerintahan (84,5%)</strong> dan <strong>Sosial (81,2%)</strong>, sementara fokus penguatan diarahkan pada <strong>Lingkungan Pesisir &amp; Ekonomi UMKM</strong>.
                </p>
            </div>
            <?php if ($kemendesScore): ?>
                <div class="bg-white/15 backdrop-blur border border-white/25 rounded-2xl p-5 text-center shrink-0 min-w-[180px]">
                    <div class="text-xs uppercase text-emerald-100 font-semibold">Skor Indeks Desa</div>
                    <div class="text-4xl font-extrabold mt-1"><?= number_format((float) $kemendesScore['value_number'], 2, ',', '.') ?></div>
                    <div class="text-xs text-amber-300 font-bold mt-1">Skala 0 – 100 Poin</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- GRAFIK KEMENDES PDTT & STATISTIK MASALAH PRIORITAS -->
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm min-w-0">
            <h3 class="font-bold text-slate-900 mb-1">Capaian 6 Dimensi Indeks Desa (Kemendes PDTT)</h3>
            <p class="text-xs text-slate-500 mb-4">Mengukur kekuatan layanan dasar, sosial, ekonomi, lingkungan, aksesibilitas &amp; tata kelola.</p>
            <div class="relative w-full h-64 sm:h-72"><canvas id="chartKemendesIndex"></canvas></div>
        </div>

        <div class="bg-white border border-rose-200 rounded-2xl p-4 sm:p-6 shadow-sm min-w-0">
            <h3 class="font-bold text-rose-800 mb-1">Statistik Masalah Prioritas Warga (SDGs Desa)</h3>
            <p class="text-xs text-slate-500 mb-4">Data kesenjangan sosial &amp; sanitasi sebagai acuan prioritas Dana Desa dan mitra CSR.</p>
            <div class="relative w-full h-64 sm:h-72"><canvas id="chartVillageProblems"></canvas></div>
        </div>
    </div>

    <!-- KARTU INDIKATOR MASALAH LENGKAP -->
    <?php if (!empty($problemItems)): ?>
        <div class="bg-white border border-rose-200 rounded-2xl p-4 sm:p-6 shadow-sm">
            <h2 class="text-lg sm:text-xl font-bold text-rose-800 mb-4">Rincian Indikator Masalah &amp; Kebutuhan Penanganan Desa</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($problemItems as $prob): ?>
                    <div class="bg-rose-50/70 border border-rose-200 rounded-xl p-4 flex flex-col justify-between min-w-0">
                        <div class="text-sm font-semibold text-slate-800 mb-2"><?= Security::e($prob['label']) ?></div>
                        <div class="text-2xl font-extrabold text-rose-700">
                            <?= number_format((float) $prob['value_number'], fmod((float) $prob['value_number'], 1.0) > 0 ? 1 : 0, ',', '.') ?>
                            <span class="text-sm font-bold"><?= Security::e($prob['unit']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- GRAFIK SEKTORAL EKSISTING -->
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm min-w-0">
            <h3 class="font-bold text-slate-900 mb-3">Mata Pencaharian Pokok Penduduk</h3>
            <div class="relative w-full h-60 sm:h-64"><canvas id="chartLivelihoods"></canvas></div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm min-w-0">
            <h3 class="font-bold text-slate-900 mb-3">Tingkat Pendidikan Penduduk</h3>
            <div class="relative w-full h-60 sm:h-64"><canvas id="chartEducations"></canvas></div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm min-w-0">
            <h3 class="font-bold text-slate-900 mb-3">Produksi Pertanian (Ton/Tahun)</h3>
            <div class="relative w-full h-60 sm:h-64"><canvas id="chartAgriculture"></canvas></div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm min-w-0">
            <h3 class="font-bold text-slate-900 mb-3">Jenis Permukaan Jalan &amp; Demografi Agama</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-4 h-auto sm:h-64">
                <div class="relative w-full h-56 sm:h-60"><canvas id="chartInfrastructure"></canvas></div>
                <div class="relative w-full h-56 sm:h-60"><canvas id="chartReligions"></canvas></div>
            </div>
        </div>
    </div>

    <!-- KARTU DATA SEKTORAL B-I -->
    <div class="space-y-6">
        <?php foreach ($domainTitles as $domainKey => $domainTitle): ?>
            <?php if (!empty($groupedStats[$domainKey])): ?>
                <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
                    <h2 class="text-lg sm:text-xl font-bold text-emerald-800 mb-4"><?= Security::e($domainTitle) ?></h2>
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                        <?php foreach ($groupedStats[$domainKey] as $subGroup => $items): ?>
                            <div class="border border-slate-100 bg-slate-50 rounded-xl p-4 min-w-0">
                                <h4 class="font-bold text-sm text-slate-800 mb-2 border-b border-slate-200 pb-1.5"><?= Security::e($subGroup) ?></h4>
                                <ul class="space-y-2 text-sm">
                                    <?php foreach ($items as $row): ?>
                                        <li class="flex justify-between items-start gap-3">
                                            <span class="text-slate-600 break-words min-w-0"><?= Security::e($row['label']) ?></span>
                                            <span class="font-bold text-slate-900 whitespace-nowrap shrink-0"><?= number_format((float) $row['value_number'], fmod((float) $row['value_number'], 1.0) > 0 ? 1 : 0, ',', '.') ?> <?= Security::e($row['unit']) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <!-- DIREKTORI FASILITAS PUBLIK -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
        <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">Direktori Fasilitas Publik Desa</h2>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[540px] text-sm text-left">
                <thead class="bg-slate-100 text-slate-700">
                    <tr>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Jenis</th>
                        <th class="p-3">Nama Fasilitas</th>
                        <th class="p-3 text-center">Jumlah</th>
                        <th class="p-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($facilities as $fac): ?>
                        <tr>
                            <td class="p-3 capitalize font-medium text-emerald-700"><?= Security::e($fac['category']) ?></td>
                            <td class="p-3"><?= Security::e($fac['sub_type']) ?></td>
                            <td class="p-3 font-semibold text-slate-900"><?= Security::e($fac['name']) ?></td>
                            <td class="p-3 text-center font-bold"><?= (int) $fac['quantity'] ?></td>
                            <td class="p-3 text-slate-600"><?= Security::e($fac['condition_note']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>