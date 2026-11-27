<?php
use App\Core\Security;
?>
<div class="space-y-6">
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold uppercase">Item Statistik Desa</div>
            <div class="text-3xl font-extrabold text-emerald-700 mt-1"><?= (int) $totalStats ?></div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold uppercase">Wisata, Budaya & UMKM</div>
            <div class="text-3xl font-extrabold text-amber-600 mt-1"><?= (int) $totalPotentials ?></div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold uppercase">Agenda & Kegiatan</div>
            <div class="text-3xl font-extrabold text-sky-600 mt-1"><?= (int) $totalActivities ?></div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold uppercase">Aspirasi Belum Dibaca</div>
            <div class="text-3xl font-extrabold text-rose-600 mt-1"><?= (int) $newMessagesCount ?></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-slate-900">Pesan & Aspirasi Warga Terbaru</h2>
            <a href="/admin/messages" class="text-xs text-emerald-700 font-semibold hover:underline">Kelola Semua &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100 text-sm">
            <?php foreach ($recentMessages as $m): ?>
                <div class="py-3 flex flex-wrap justify-between gap-2">
                    <div>
                        <span class="font-bold text-slate-900"><?= Security::e($m['ticket_code']) ?></span> —
                        <span class="font-semibold"><?= Security::e($m['subject']) ?></span>
                        <div class="text-xs text-slate-500">Dari: <?= Security::e($m['sender_name']) ?></div>
                    </div>
                    <span class="h-fit text-xs uppercase font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800"><?= Security::e($m['status']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>