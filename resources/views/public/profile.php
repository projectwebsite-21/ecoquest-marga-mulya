<?php
use App\Core\Security;
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-10 sm:space-y-12">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-2">Profil <?= Security::e($settings['nama_desa'] ?? 'Desa Marga Mulya') ?></h1>
        <p class="text-sm sm:text-base text-slate-600"><?= Security::e($settings['kecamatan'] ?? '') ?>, <?= Security::e($settings['kabupaten'] ?? '') ?>, <?= Security::e($settings['provinsi'] ?? '') ?></p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="cultural-card-corner bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <h2 class="text-xl font-bold text-emerald-800 mb-3">Visi Desa</h2>
            <p class="text-slate-700 leading-relaxed"><?= nl2br(Security::e($settings['visi'] ?? '')) ?></p>
        </div>
        <div class="cultural-card-corner bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <h2 class="text-xl font-bold text-emerald-800 mb-3">Misi Desa</h2>
            <p class="text-slate-700 leading-relaxed"><?= nl2br(Security::e($settings['misi'] ?? '')) ?></p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-4">A. Kondisi Geografis &amp; Penggunaan Lahan</h2>
        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <div class="space-y-3 text-sm">
                <div class="p-3 bg-emerald-50 rounded-xl"><span class="font-semibold">Luas Wilayah:</span> <?= Security::e($settings['luas_wilayah'] ?? '-') ?></div>
                <div class="p-3 bg-slate-50 rounded-xl"><span class="font-semibold">Batas Utara:</span> <?= Security::e($settings['batas_utara'] ?? '-') ?></div>
                <div class="p-3 bg-slate-50 rounded-xl"><span class="font-semibold">Batas Timur:</span> <?= Security::e($settings['batas_timur'] ?? '-') ?></div>
                <div class="p-3 bg-slate-50 rounded-xl"><span class="font-semibold">Batas Selatan:</span> <?= Security::e($settings['batas_selatan'] ?? '-') ?></div>
                <div class="p-3 bg-slate-50 rounded-xl"><span class="font-semibold">Batas Barat:</span> <?= Security::e($settings['batas_barat'] ?? '-') ?></div>
            </div>
            <div class="h-64"><canvas id="chartLandUse"></canvas></div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-slate-700">
                        <tr><th class="p-2.5 rounded-tl-lg">Penggunaan Lahan</th><th class="p-2.5 rounded-tr-lg text-right">Luas (Ha)</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($landUses as $lu): ?>
                            <tr><td class="p-2.5"><?= Security::e($lu['category_name']) ?></td><td class="p-2.5 text-right font-semibold"><?= number_format((float) $lu['area_hectares'], 2, ',', '.') ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">
            <h3 class="font-bold text-slate-800 mb-2">Peta Satelit, Batas Wilayah &amp; Fasilitas Desa</h3>
            <div id="village-map" data-lat="<?= Security::e($settings['koordinat_lat'] ?? '-6.03643') ?>" data-lng="<?= Security::e($settings['koordinat_lng'] ?? '106.53173') ?>" class="w-full h-80 sm:h-[460px] rounded-2xl border border-slate-200"></div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">B. Pemerintahan Desa &amp; Kecamatan</h2>
            <span class="text-sm bg-emerald-100 text-emerald-800 font-semibold px-3 py-1 rounded-full">
                <?= Security::e($settings['jumlah_rw'] ?? '5') ?> RW • <?= Security::e($settings['jumlah_rt'] ?? '25') ?> RT
            </span>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php foreach ($officials as $off): ?>
                <div class="border border-slate-200 rounded-xl p-4 flex items-center gap-3 bg-slate-50">
                    <img src="<?= Security::e($off['photo_url']) ?>" alt="<?= Security::e($off['name']) ?>" class="w-12 h-12 rounded-full shrink-0">
                    <div class="min-w-0">
                        <div class="font-bold text-sm text-slate-900"><?= Security::e($off['name']) ?></div>
                        <div class="text-xs text-emerald-700 font-medium"><?= Security::e($off['position']) ?></div>
                        <div class="text-[11px] text-slate-500 mt-0.5"><?= Security::e($off['education']) ?> • <?= Security::e($off['status']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-4">J. Budaya &amp; Kesenian Lokal</h2>
        <div class="grid md:grid-cols-3 gap-5">
            <?php foreach ($cultures as $cul): ?>
                <div class="cultural-card-corner border border-slate-200 rounded-xl p-4">
                    <h3 class="font-bold text-slate-900 mb-1"><?= Security::e($cul['title']) ?></h3>
                    <p class="text-xs text-emerald-700 mb-2"><?= Security::e($cul['address_location']) ?></p>
                    <p class="text-sm text-slate-600"><?= Security::e($cul['description']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>