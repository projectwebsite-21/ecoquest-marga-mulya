<?php
use App\Core\Security;
?>
<div class="space-y-6">
    <?php if (!empty($flashError)): ?>
        <div class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3 rounded-xl text-sm font-medium"><?= Security::e($flashError) ?></div>
    <?php endif; ?>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold uppercase">Item Statistik Desa</div>
            <div class="text-3xl font-extrabold text-emerald-700 mt-1"><?= (int) $totalStats ?></div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold uppercase">Wisata, Budaya &amp; UMKM</div>
            <div class="text-3xl font-extrabold text-amber-600 mt-1"><?= (int) $totalPotentials ?></div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold uppercase">Agenda &amp; Kegiatan</div>
            <div class="text-3xl font-extrabold text-sky-600 mt-1"><?= (int) $totalActivities ?></div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="text-xs text-slate-500 font-semibold uppercase">Aspirasi Belum Dibaca</div>
            <div class="text-3xl font-extrabold text-rose-600 mt-1"><?= (int) $newMessagesCount ?></div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-slate-900">Pesan &amp; Aspirasi Warga Terbaru</h2>
                <a href="/admin/messages" class="text-xs text-emerald-700 font-semibold hover:underline">Kelola Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 text-sm">
                <?php foreach ($recentMessages as $m): ?>
                    <div class="py-3 flex flex-wrap justify-between gap-2">
                        <div>
                            <span class="font-bold text-slate-900"><?= Security::e($m['ticket_code']) ?></span> —
                            <span class="font-semibold"><?= Security::e($m['subject']) ?></span>
                            <div class="text-xs text-slate-500">Dari: <?= Security::e($m['sender_name']) ?><?php if (!empty($m['evidence_image'])): ?> • <a href="/admin/messages" class="text-emerald-700 font-semibold hover:underline">Ada Bukti Foto</a><?php endif; ?></div>
                        </div>
                        <span class="h-fit text-xs uppercase font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800"><?= Security::e($m['status']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-fit">
            <h2 class="font-bold text-slate-900 mb-3">Keamanan: Ubah Kata Sandi Admin</h2>
            <form method="POST" action="/admin/password" class="space-y-3 text-sm">
                <?= Security::csrfField() ?>
                <input type="password" name="current_password" required placeholder="Kata sandi saat ini" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <input type="password" name="new_password" required minlength="8" placeholder="Kata sandi baru (min. 8 huruf)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <input type="password" name="confirm_password" required minlength="8" placeholder="Ulangi kata sandi baru" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 rounded-xl">Simpan Kata Sandi</button>
            </form>
        </div>
    </div>
</div>