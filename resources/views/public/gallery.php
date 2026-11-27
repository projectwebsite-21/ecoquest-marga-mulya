<?php
use App\Core\Security;
$cats = ['semua' => 'Semua Foto', 'wisata' => 'Wisata', 'lingkungan' => 'Lingkungan', 'umkm' => 'UMKM', 'kegiatan' => 'Kegiatan', 'infrastruktur' => 'Infrastruktur', 'budaya' => 'Budaya'];
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Galeri Dokumentasi Desa Marga Mulya</h1>
        <p class="text-slate-600">Dokumentasi visual potensi pesisir, kegiatan warga, produk UMKM, dan pembangunan desa.</p>
    </div>

    <div class="flex flex-wrap gap-2">
        <?php foreach ($cats as $key => $label): ?>
            <a href="/galeri?category=<?= $key ?>" class="px-4 py-2 rounded-full text-sm font-semibold <?= $currentCategory === $key ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($galleries as $g): ?>
            <div data-gallery-item data-src="<?= Security::e($g['media_url']) ?>" data-title="<?= Security::e($g['title']) ?>" data-caption="<?= Security::e($g['caption']) ?>" class="cursor-pointer group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="overflow-hidden h-52">
                    <img src="<?= Security::e($g['media_url']) ?>" alt="<?= Security::e($g['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <div class="p-4">
                    <div class="flex justify-between items-center text-xs text-slate-500 mb-1">
                        <span class="uppercase font-bold text-emerald-700"><?= Security::e($g['category']) ?></span>
                        <span><?= Security::e($g['taken_at']) ?></span>
                    </div>
                    <h3 class="font-bold text-slate-900"><?= Security::e($g['title']) ?></h3>
                    <p class="text-xs text-slate-600 mt-1 line-clamp-2"><?= Security::e($g['caption']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<div id="gallery-modal" class="hidden fixed inset-0 z-50 bg-black/80 items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl">
        <div class="flex justify-between items-center px-5 py-3 border-b border-slate-200">
            <h3 id="gallery-modal-title" class="font-bold text-slate-900"></h3>
            <button id="gallery-modal-close" type="button" class="text-2xl leading-none text-slate-500 hover:text-slate-900">&times;</button>
        </div>
        <img id="gallery-modal-img" src="" alt="" class="w-full max-h-[60vh] object-contain bg-slate-900">
        <p id="gallery-modal-caption" class="p-4 text-sm text-slate-600"></p>
    </div>
</div>