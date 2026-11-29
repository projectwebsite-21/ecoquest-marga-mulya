<?php
use App\Core\Security;
?>
<div class="space-y-8">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
            <h2 class="font-bold mb-3">+ Tambah Aparat Desa / Kecamatan</h2>
            <form method="POST" action="/admin/officials/store" class="space-y-3 text-sm">
                <?= Security::csrfField() ?>
                <input type="text" name="name" required placeholder="Nama Lengkap & Gelar" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <input type="text" name="position" required placeholder="Jabatan" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <div class="grid grid-cols-2 gap-2">
                    <select name="level" class="px-3 py-2 border border-slate-300 rounded-xl"><option value="desa">Desa</option><option value="kecamatan">Kecamatan</option></select>
                    <select name="gender" class="px-3 py-2 border border-slate-300 rounded-xl"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="education" placeholder="Pendidikan (S1/SLTA)" class="px-3 py-2 border border-slate-300 rounded-xl">
                    <input type="text" name="status" value="Aktif" placeholder="Status" class="px-3 py-2 border border-slate-300 rounded-xl">
                </div>
                <button type="submit" class="w-full bg-emerald-600 text-white font-bold py-2.5 rounded-xl">Simpan Aparat</button>
            </form>
        </div>
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3">
            <h2 class="font-bold">CRUD Aparat Pemerintahan (Data B)</h2>
            <?php foreach ($officials as $o): ?>
                <div class="border border-slate-200 rounded-xl p-3 bg-slate-50 space-y-2 text-xs">
                    <form method="POST" action="/admin/officials/update" class="grid sm:grid-cols-6 gap-2 items-center">
                        <?= Security::csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
                        <input type="text" name="name" value="<?= Security::e($o['name']) ?>" class="sm:col-span-2 px-2.5 py-1.5 border border-slate-300 rounded-lg bg-white font-semibold">
                        <input type="text" name="position" value="<?= Security::e($o['position']) ?>" class="sm:col-span-2 px-2.5 py-1.5 border border-slate-300 rounded-lg bg-white">
                        <select name="level" class="px-2 py-1.5 border border-slate-300 rounded-lg bg-white">
                            <option value="desa" <?= $o['level'] === 'desa' ? 'selected' : '' ?>>Desa</option>
                            <option value="kecamatan" <?= $o['level'] === 'kecamatan' ? 'selected' : '' ?>>Kecamatan</option>
                        </select>
                        <input type="hidden" name="gender" value="<?= Security::e($o['gender']) ?>">
                        <input type="hidden" name="education" value="<?= Security::e($o['education']) ?>">
                        <input type="hidden" name="status" value="<?= Security::e($o['status']) ?>">
                        <button type="submit" class="bg-emerald-600 text-white font-bold py-1.5 px-3 rounded-lg">Update</button>
                    </form>
                    <div class="flex justify-between items-center text-[11px] text-slate-500">
                        <span>Pendidikan: <?= Security::e($o['education']) ?> • Status: <?= Security::e($o['status']) ?></span>
                        <form method="POST" action="/admin/officials/delete" data-confirm="Hapus aparat ini?">
                            <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
                            <button type="submit" class="text-rose-600 font-bold hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
            <h2 class="font-bold mb-3">+ Tambah Fasilitas Publik Desa</h2>
            <form method="POST" action="/admin/facilities/store" class="space-y-3 text-sm">
                <?= Security::csrfField() ?>
                <select name="category" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                    <option value="pemerintahan">Pemerintahan</option><option value="keamanan">Keamanan</option>
                    <option value="ibadah">Ibadah</option><option value="pendidikan">Pendidikan</option>
                    <option value="kesehatan">Kesehatan</option><option value="ekonomi">Ekonomi</option>
                </select>
                <input type="text" name="sub_type" required placeholder="Jenis (mis: Posyandu / SD)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <input type="text" name="name" required placeholder="Nama Fasilitas" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" name="quantity" value="1" min="1" class="px-3 py-2 border border-slate-300 rounded-xl">
                    <input type="text" name="condition_note" value="Baik" class="px-3 py-2 border border-slate-300 rounded-xl">
                </div>
                <button type="submit" class="w-full bg-slate-800 text-white font-bold py-2.5 rounded-xl">Simpan Fasilitas</button>
            </form>
        </div>
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3">
            <h2 class="font-bold">CRUD Direktori Fasilitas Publik</h2>
            <?php foreach ($facilities as $f): ?>
                <div class="border border-slate-200 rounded-xl p-3 bg-slate-50 space-y-2 text-xs">
                    <form method="POST" action="/admin/facilities/update" class="grid sm:grid-cols-6 gap-2 items-center">
                        <?= Security::csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
                        <select name="category" class="px-2 py-1.5 border border-slate-300 rounded-lg bg-white">
                            <?php foreach (['pemerintahan','keamanan','ibadah','pendidikan','kesehatan','ekonomi'] as $cat): ?>
                                <option value="<?= $cat ?>" <?= $f['category'] === $cat ? 'selected' : '' ?>><?= ucfirst($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="text" name="name" value="<?= Security::e($f['name']) ?>" class="sm:col-span-2 px-2.5 py-1.5 border border-slate-300 rounded-lg bg-white font-semibold">
                        <input type="number" name="quantity" value="<?= (int) $f['quantity'] ?>" class="px-2 py-1.5 border border-slate-300 rounded-lg bg-white">
                        <input type="text" name="condition_note" value="<?= Security::e($f['condition_note']) ?>" class="px-2 py-1.5 border border-slate-300 rounded-lg bg-white">
                        <input type="hidden" name="sub_type" value="<?= Security::e($f['sub_type']) ?>">
                        <button type="submit" class="bg-emerald-600 text-white font-bold py-1.5 px-3 rounded-lg">Update</button>
                    </form>
                    <div class="flex justify-between items-center text-[11px] text-slate-500">
                        <span>Jenis: <?= Security::e($f['sub_type']) ?></span>
                        <form method="POST" action="/admin/facilities/delete" data-confirm="Hapus fasilitas?">
                            <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
                            <button type="submit" class="text-rose-600 font-bold hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>