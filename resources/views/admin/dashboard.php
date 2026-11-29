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
                            <div class="text-xs text-slate-500">
                                Dari: <?= Security::e($m['sender_name']) ?> • <?= Security::e(date('d M Y, H:i', strtotime($m['created_at']))) ?> WIB
                                <?php if (!empty($m['evidence_image'])): ?> • <a href="/admin/messages" class="text-emerald-700 font-semibold hover:underline">Ada Bukti Foto</a><?php endif; ?>
                            </div>
                        </div>
                        <span class="h-fit text-xs uppercase font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800"><?= Security::e($m['status']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-fit">
            <h2 class="font-bold text-slate-900 mb-3">Keamanan: Ubah Kata Sandi Anda</h2>
            <form method="POST" action="/admin/password" class="space-y-3 text-sm">
                <?= Security::csrfField() ?>
                <input type="password" name="current_password" required placeholder="Kata sandi saat ini" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <input type="password" name="new_password" required minlength="8" placeholder="Kata sandi baru (min. 8 huruf)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <input type="password" name="confirm_password" required minlength="8" placeholder="Ulangi kata sandi baru" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 rounded-xl">Simpan Kata Sandi</button>
            </form>
        </div>
    </div>

    <!-- CRUD AKUN OPERATOR / ADMIN DESA -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <h2 class="font-bold text-slate-900">CRUD Akun Operator Admin CMS</h2>
        <form method="POST" action="/admin/users/store" class="grid sm:grid-cols-5 gap-2.5 text-sm">
            <?= Security::csrfField() ?>
            <input type="text" name="name" required placeholder="Nama Operator" class="px-3 py-2 border border-slate-300 rounded-xl">
            <input type="email" name="email" required placeholder="Email Login" class="px-3 py-2 border border-slate-300 rounded-xl">
            <input type="password" name="password" required minlength="8" placeholder="Kata Sandi (min. 8)" class="px-3 py-2 border border-slate-300 rounded-xl">
            <select name="role" class="px-3 py-2 border border-slate-300 rounded-xl bg-white"><option value="operator">Operator</option><option value="superadmin">Superadmin</option></select>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl px-4 py-2">+ Tambah Akun</button>
        </form>
        <div class="divide-y divide-slate-100 text-xs">
            <?php foreach ($adminUsers as $u): ?>
                <div class="py-2.5 flex flex-wrap items-center justify-between gap-2">
                    <form method="POST" action="/admin/users/update" class="flex flex-wrap items-center gap-2 flex-1">
                        <?= Security::csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                        <input type="text" name="name" value="<?= Security::e($u['name']) ?>" class="px-2.5 py-1.5 border border-slate-300 rounded-lg font-semibold">
                        <span class="text-slate-500"><?= Security::e($u['email']) ?></span>
                        <select name="role" class="px-2 py-1.5 border border-slate-300 rounded-lg bg-white">
                            <option value="operator" <?= $u['role'] === 'operator' ? 'selected' : '' ?>>Operator</option>
                            <option value="superadmin" <?= $u['role'] === 'superadmin' ? 'selected' : '' ?>>Superadmin</option>
                        </select>
                        <button type="submit" class="bg-emerald-600 text-white font-bold px-3 py-1.5 rounded-lg">Update</button>
                    </form>
                    <?php if ((int) $u['id'] !== (int) ($adminUser['id'] ?? 0)): ?>
                        <form method="POST" action="/admin/users/delete" data-confirm="Hapus akun operator ini?">
                            <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <button type="submit" class="text-rose-600 font-bold px-2.5 py-1.5">Hapus</button>
                        </form>
                    <?php else: ?>
                        <span class="text-[11px] text-emerald-700 font-semibold px-2">Akun Aktif</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>