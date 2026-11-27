<?php
use App\Core\Security;
$menus = [
    ['key' => 'home',        'label' => 'Beranda',        'url' => '/',               'tip' => 'Ringkasan & info terkini'],
    ['key' => 'profile',     'label' => 'Profil Desa',    'url' => '/profil-desa',    'tip' => 'Visi, geografi & aparat'],
    ['key' => 'information', 'label' => 'Informasi Desa', 'url' => '/informasi-desa', 'tip' => 'Statistik & Indeks Kemendes'],
    ['key' => 'potentials',  'label' => 'Wisata & UMKM',  'url' => '/potensi-desa',   'tip' => 'Destinasi, budaya & produk'],
    ['key' => 'activities',  'label' => 'Kegiatan',       'url' => '/kegiatan',       'tip' => 'Agenda rutin & organisasi'],
    ['key' => 'gallery',     'label' => 'Galeri',         'url' => '/galeri',         'tip' => 'Dokumentasi foto desa'],
    ['key' => 'contact',     'label' => 'Kontak',         'url' => '/kontak',         'tip' => 'Aspirasi & usulan data'],
];
?>
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
        <a href="/" class="flex items-center gap-2.5 sm:gap-3 min-w-0">
            <img src="/assets/img/logo-desa.png" alt="Logo Desa" class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 object-contain">
            <div class="min-w-0">
                <div class="font-bold text-sm sm:text-base text-slate-900 leading-tight truncate"><?= Security::e($settings['nama_desa'] ?? 'Desa Marga Mulya') ?></div>
                <div class="text-[11px] sm:text-xs text-emerald-700 font-medium truncate">Portal Digital EcoQuest</div>
            </div>
        </a>

        <nav class="hidden lg:flex items-center gap-1 shrink-0 t-tt-group">
            <?php foreach ($menus as $m): ?>
                <?php $isActive = ($activeMenu ?? '') === $m['key']; ?>
                <a href="<?= $m['url'] ?>"
                   data-tooltip="<?= Security::e($m['tip']) ?>"
                   aria-describedby="nav-tooltip"
                   class="t-tt-trigger px-3 py-2 rounded-lg text-sm font-medium transition <?= $isActive ? 'bg-emerald-600 text-white' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-700' ?>">
                    <?= $m['label'] ?>
                </a>
            <?php endforeach; ?>
            <span class="t-tt" id="nav-tooltip" role="tooltip" aria-hidden="true" data-show="false">
                <span class="t-tt-text"></span>
            </span>
        </nav>

        <button id="mobile-menu-btn" type="button" class="lg:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-slate-700 hover:bg-slate-100 active:bg-slate-200" aria-label="Buka Menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 shadow-lg">
        <?php foreach ($menus as $m): ?>
            <?php $isActive = ($activeMenu ?? '') === $m['key']; ?>
            <a href="<?= $m['url'] ?>" class="block px-4 py-3 rounded-xl text-sm font-semibold <?= $isActive ? 'bg-emerald-600 text-white' : 'text-slate-700 hover:bg-emerald-50' ?>">
                <?= $m['label'] ?>
            </a>
        <?php endforeach; ?>
    </div>
</header>