<?php
use App\Core\Security;
$cats = ['semua' => 'Semua Agenda', 'kegiatan_rutin' => 'Kegiatan Rutin', 'organisasi' => 'Organisasi Desa', 'berita' => 'Berita Desa'];
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 mb-2">L. Organisasi & Kegiatan Rutin Desa</h1>
        <p class="text-slate-600">Informasi jadwal kegiatan masyarakat, PKK, Karang Taruna, Posyandu, dan aksi pelestarian pesisir.</p>
    </div>

    <div class="flex flex-wrap gap-2">
        <?php foreach ($cats as $key => $label): ?>
            <a href="/kegiatan?category=<?= $key ?>" class="px-4 py-2 rounded-full text-sm font-semibold <?= $currentCategory === $key ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <?php foreach ($activities as $act): ?>
            <article class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm flex flex-col sm:flex-row">
                <img src="<?= Security::e($act['image_url']) ?>" alt="<?= Security::e($act['title']) ?>" class="w-full sm:w-44 h-44 sm:h-auto object-cover shrink-0">
                <div class="p-5 flex-1">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold uppercase px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800"><?= Security::e(str_replace('_', ' ', $act['category'])) ?></span>
                        <span class="text-xs text-slate-500"><?= Security::e($act['event_date']) ?></span>
                    </div>
                    <h2 class="font-bold text-lg text-slate-900 mb-1"><?= Security::e($act['title']) ?></h2>
                    <p class="text-xs font-semibold text-amber-700 mb-2"><?= Security::e($act['organization_name']) ?> • <?= Security::e($act['schedule_info']) ?></p>
                    <p class="text-sm text-slate-600 leading-relaxed"><?= nl2br(Security::e($act['content'])) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>