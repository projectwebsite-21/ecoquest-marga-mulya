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
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8 sm:space-y-10">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-2">Informasi &amp; Statistik Desa Marga Mulya</h1>
        <p class="text-sm sm:text-base text-slate-600">Transparansi data desa terintegrasi yang dikelola langsung melalui CMS oleh perangkat desa.</p>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
            <h3 class="font-bold text-slate-900 mb-3">Mata Pencaharian Pokok Penduduk</h3>
            <div class="h-60 sm:h-64"><canvas id="chartLivelihoods"></canvas></div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
            <h3 class="font-bold text-slate-900 mb-3">Tingkat Pendidikan Penduduk</h3>
            <div class="h-60 sm:h-64"><canvas id="chartEducations"></canvas></div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
            <h3 class="font-bold text-slate-900 mb-3">Produksi Pertanian (Ton/Tahun)</h3>
            <div class="h-60 sm:h-64"><canvas id="chartAgriculture"></canvas></div>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
            <h3 class="font-bold text-slate-900 mb-3">Jenis Permukaan Jalan &amp; Demografi Agama</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-4 h-auto sm:h-64">
                <div class="h-56 sm:h-60"><canvas id="chartInfrastructure"></canvas></div>
                <div class="h-56 sm:h-60"><canvas id="chartReligions"></canvas></div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <?php foreach ($domainTitles as $domainKey => $domainTitle): ?>
            <?php if (!empty($groupedStats[$domainKey])): ?>
                <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
                    <h2 class="text-lg sm:text-xl font-bold text-emerald-800 mb-4"><?= Security::e($domainTitle) ?></h2>
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                        <?php foreach ($groupedStats[$domainKey] as $subGroup => $items): ?>
                            <div class="border border-slate-100 bg-slate-50 rounded-xl p-4">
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