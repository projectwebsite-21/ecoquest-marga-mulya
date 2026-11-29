<?php
use App\Core\Security;
?>
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-bold text-lg mb-4">Edit Profil, Kontak &amp; Geografis Desa (Data A)</h2>
        <form method="POST" action="/admin/settings/update" class="space-y-4">
            <?= Security::csrfField() ?>
            <div class="grid sm:grid-cols-2 gap-4">
                <?php foreach ($settingsList as $s): ?>
                    <div class="<?= strlen($s['value_text']) > 80 ? 'sm:col-span-2' : '' ?>">
                        <label class="block text-xs font-bold text-slate-600 mb-1"><?= Security::e($s['label']) ?></label>
                        <?php if (strlen($s['value_text']) > 80): ?>
                            <textarea name="settings[<?= Security::e($s['key_name']) ?>]" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm"><?= Security::e($s['value_text']) ?></textarea>
                        <?php else: ?>
                            <input type="text" name="settings[<?= Security::e($s['key_name']) ?>]" value="<?= Security::e($s['value_text']) ?>" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2.5 rounded-xl text-sm">Simpan Semua Pengaturan</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4 h-fit">
        <h2 class="font-bold text-lg">CRUD Penggunaan Lahan (Ha)</h2>
        <form method="POST" action="/admin/settings/land-use" class="space-y-2">
            <?= Security::csrfField() ?>
            <input type="text" name="category_name" required placeholder="Jenis Lahan (mis: Tambak)" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            <input type="number" step="0.01" name="area_hectares" required placeholder="Luas (Ha)" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm">
            <button type="submit" class="w-full bg-slate-800 text-white text-sm font-semibold py-2 rounded-xl">+ Tambah Lahan</button>
        </form>
        <div class="divide-y divide-slate-100 text-sm">
            <?php foreach ($landUses as $lu): ?>
                <div class="py-2.5 space-y-1.5">
                    <form method="POST" action="/admin/settings/land-use/update" class="flex flex-wrap gap-1.5 items-center">
                        <?= Security::csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $lu['id'] ?>">
                        <input type="text" name="category_name" value="<?= Security::e($lu['category_name']) ?>" class="flex-1 min-w-[110px] px-2 py-1 border border-slate-300 rounded-lg text-xs font-semibold">
                        <input type="number" step="0.01" name="area_hectares" value="<?= Security::e($lu['area_hectares']) ?>" class="w-20 px-2 py-1 border border-slate-300 rounded-lg text-xs">
                        <button type="submit" class="bg-emerald-600 text-white text-[11px] font-bold px-2.5 py-1 rounded-lg">Simpan</button>
                    </form>
                    <form method="POST" action="/admin/settings/land-use/delete" data-confirm="Hapus data lahan ini?">
                        <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $lu['id'] ?>">
                        <button type="submit" class="text-[11px] text-rose-600 hover:underline font-semibold">Hapus item ini</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>