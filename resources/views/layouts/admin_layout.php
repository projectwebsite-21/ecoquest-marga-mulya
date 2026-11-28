<?php
use App\Core\Security;
$navs = [
    ['key' => 'dashboard',  'label' => 'Ringkasan',           'url' => '/admin/dashboard'],
    ['key' => 'settings',   'label' => 'Profil & Geografis',  'url' => '/admin/settings'],
    ['key' => 'officials',  'label' => 'Aparat & Fasilitas',  'url' => '/admin/officials'],
    ['key' => 'statistics', 'label' => 'Data Statistik (B-I)','url' => '/admin/statistics'],
    ['key' => 'potentials', 'label' => 'Wisata, Budaya & UMKM','url'=> '/admin/potentials'],
    ['key' => 'activities', 'label' => 'Kegiatan & Organisasi','url'=> '/admin/activities'],
    ['key' => 'galleries',  'label' => 'Galeri Foto',         'url' => '/admin/galleries'],
    ['key' => 'messages',   'label' => 'Aspirasi Warga',      'url' => '/admin/messages'],
    ['key' => 'guide',      'label' => 'Panduan Perangkat Desa','url'=> '/admin/guide'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= Security::e($pageTitle ?? 'CMS Admin — Desa Marga Mulya') ?></title>
    <link rel="icon" type="image/svg+xml" href="/assets/img/logo-desa.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col md:flex-row">
    <aside class="w-full md:w-64 bg-emerald-950 text-emerald-100 shrink-0 flex flex-col">
        <div class="p-4 sm:p-5 border-b border-emerald-900 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <img src="/assets/img/logo-desa.png" alt="Logo" class="w-9 h-9">
                <div>
                    <div class="font-bold text-white text-sm">CMS Marga Mulya</div>
                    <div class="text-[11px] text-emerald-300">Panel Perangkat Desa</div>
                </div>
            </div>
            <button id="admin-menu-btn" type="button" class="md:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl bg-emerald-900 text-white" aria-label="Menu Admin">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        <div id="admin-sidebar-nav" class="hidden md:flex flex-col flex-1">
            <nav class="p-3 space-y-1 flex-1 overflow-y-auto">
                <?php foreach ($navs as $n): ?>
                    <?php $active = ($activeAdmin ?? '') === $n['key']; ?>
                    <a href="<?= $n['url'] ?>" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium transition <?= $active ? 'bg-emerald-600 text-white shadow' : 'hover:bg-emerald-900 text-emerald-100' ?>">
                        <?= $n['label'] ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="p-4 border-t border-emerald-900 space-y-2">
                <a href="/" target="_blank" class="block text-center text-xs bg-emerald-900 hover:bg-emerald-800 py-2.5 rounded-lg text-emerald-100">Lihat Website Publik &nearr;</a>
                <form method="POST" action="/admin/logout">
                    <?= Security::csrfField() ?>
                    <button type="submit" class="w-full text-xs bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2.5 rounded-lg">Keluar (Logout)</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-2">
            <h1 class="font-bold text-base sm:text-lg text-slate-900"><?= Security::e($pageTitle ?? 'Dashboard') ?></h1>
            <span class="text-xs bg-emerald-50 text-emerald-800 border border-emerald-200 px-3 py-1 rounded-full font-medium">
                Operator: <?= Security::e($adminUser['name'] ?? 'Admin') ?>
            </span>
        </header>
        <main class="p-4 sm:p-6 flex-1 overflow-x-auto">
            <?php if (!empty($flashSuccess)): ?>
                <div class="mb-5 bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3 rounded-xl text-sm font-medium"><?= Security::e($flashSuccess) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </main>
    </div>

    <script src="/assets/js/admin-cms.js"></script>
    <script src="/assets/js/input-clear.js"></script>
</body>
</html>