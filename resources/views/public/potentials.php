<?php
use App\Core\Security;

$totalAll = ($counts['wisata'] ?? 0) + ($counts['umkm'] ?? 0) + ($counts['budaya'] ?? 0);
$tabs = [
    'semua'  => "Semua ($totalAll)",
    'wisata' => 'Wisata Desa (' . ($counts['wisata'] ?? 0) . ')',
    'umkm'   => 'UMKM & Produk Lokal (' . ($counts['umkm'] ?? 0) . ')',
    'budaya' => 'Budaya & Kesenian (' . ($counts['budaya'] ?? 0) . ')',
];

$sectionMeta = [
    'wisata' => [
        'title' => '1. Wisata Desa Marga Mulya (Data K)',
        'desc'  => 'Destinasi pantai, ekowisata mangrove, dan wisata keluarga di kawasan pesisir.',
        'badge' => 'bg-sky-100 text-sky-800 border border-sky-200',
        'label' => 'Wisata Desa',
        'accent'=> 'border-l-4 border-sky-500 pl-3',
    ],
    'umkm' => [
        'title' => '2. UMKM & Produk Lokal Warga (Data M)',
        'desc'  => 'Produk olahan laut dan kerajinan daur ulang PKK yang dapat dipesan langsung ke pelaku usaha.',
        'badge' => 'bg-amber-100 text-amber-800 border border-amber-200',
        'label' => 'UMKM Lokal',
        'accent'=> 'border-l-4 border-amber-500 pl-3',
    ],
    'budaya' => [
        'title' => '3. Budaya & Kesenian Tradisional (Data J)',
        'desc'  => 'Warisan tradisi pesisir dan kelompok seni masyarakat yang tetap lestari.',
        'badge' => 'bg-purple-100 text-purple-800 border border-purple-200',
        'label' => 'Budaya & Seni',
        'accent'=> 'border-l-4 border-purple-500 pl-3',
    ],
];

$grouped = ['wisata' => [], 'umkm' => [], 'budaya' => []];
foreach ($potentials as $p) {
    $grouped[$p['type']][] = $p;
}
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-2">Wisata Pesisir, Budaya &amp; Etalase UMKM</h1>
            <p class="text-sm sm:text-base text-slate-600">Pilih tab di bawah untuk memfilter kategori Wisata, UMKM, atau Budaya Desa Marga Mulya.</p>
        </div>
        <form method="GET" action="/potensi-desa" class="flex gap-2 w-full md:w-auto">
            <input type="hidden" name="type" value="<?= Security::e($currentType) ?>">
            <input type="text" name="q" value="<?= Security::e($searchQuery) ?>" placeholder="Cari wisata, UMKM, budaya..." class="flex-1 md:w-64 px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-emerald-600">
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shrink-0">Cari</button>
        </form>
    </div>

    <div class="flex flex-wrap gap-2">
        <?php foreach ($tabs as $key => $label): ?>
            <a href="/potensi-desa?type=<?= $key ?><?= $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '' ?>" class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition <?= $currentType === $key ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($potentials)): ?>
        <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-slate-500">Data tidak ditemukan untuk kata kunci atau filter tersebut.</div>
    <?php else: ?>
        <?php foreach ($sectionMeta as $typeKey => $meta): ?>
            <?php if (!empty($grouped[$typeKey])): ?>
                <div class="space-y-4">
                    <div class="<?= $meta['accent'] ?>">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900"><?= $meta['title'] ?></h2>
                        <p class="text-xs sm:text-sm text-slate-600"><?= $meta['desc'] ?></p>
                    </div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($grouped[$typeKey] as $item): ?>
                         <div class="t-resize bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm flex flex-col">   
                                <img src="<?= Security::e($item['image_url']) ?>" alt="<?= Security::e($item['title']) ?>" class="w-full h-48 object-cover">
                                <div class="p-5 flex-1 flex flex-col">
                                    <span class="inline-block w-fit text-xs font-bold uppercase px-2.5 py-0.5 rounded-full mb-2 <?= $meta['badge'] ?>">
                                        <?= $meta['label'] ?>
                                    </span>
                                    <h3 class="font-bold text-lg text-slate-900 mb-1"><?= Security::e($item['title']) ?></h3>
                                    <p class="text-xs text-slate-500 mb-2"><?= Security::e($item['address_location']) ?></p>
                                    <p class="text-sm text-slate-600 mb-4 flex-1"><?= nl2br(Security::e($item['description'])) ?></p>
                                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                        <span class="font-bold text-sm text-emerald-700"><?= Security::e($item['price_info']) ?></span>
                                        <?php if (!empty($item['contact_wa'])): ?>
                                            <?php $wa = preg_replace('/[^0-9]/', '', $item['contact_wa']); ?>
                                            <a href="https://wa.me/<?= $wa ?>?text=Halo%20saya%20ingin%20tanya%20tentang%20<?= urlencode($item['title']) ?>" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 py-2 rounded-lg">
                                                <?= $typeKey === 'umkm' ? 'Pesan WA' : 'Tanya via WA' ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
        <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-3">Peta Lokasi Wisata, Budaya &amp; Sentra UMKM</h2>
        <div id="village-map" data-lat="<?= Security::e($settings['koordinat_lat'] ?? '-6.0468') ?>" data-lng="<?= Security::e($settings['koordinat_lng'] ?? '106.5162') ?>" class="w-full h-80 sm:h-[460px] rounded-2xl border border-slate-200"></div>
    </div>
</section>