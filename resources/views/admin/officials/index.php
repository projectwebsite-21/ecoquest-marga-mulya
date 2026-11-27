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
                <input type="text" name="position" required placeholder="Jabatan (mis: Kasi Pelayanan)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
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
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm overflow-x-auto">
            <h2 class="font-bold mb-3">Daftar Aparat Pemerintahan (Data B)</h2>
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50"><tr><th class="p-2.5">Nama</th><th class="p-2.5">Jabatan</th><th class="p-2.5">Tingkat</th><th class="p-2.5">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($officials as $o): ?>
                        <tr>
                            <td class="p-2.5 font-semibold"><?= Security::e($o['name']) ?></td>
                            <td class="p-2.5"><?= Security::e($o['position']) ?></td>
                            <td class="p-2.5 uppercase text-xs"><?= Security::e($o['level']) ?></td>
                            <td class="p-2.5">
                                <form method="POST" action="/admin/officials/delete" data-confirm="Hapus aparat ini?">
                                    <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
                                    <button type="submit" class="text-xs text-rose-600 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm overflow-x-auto">
            <h2 class="font-bold mb-3">Direktori Fasilitas Publik</h2>
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50"><tr><th class="p-2.5">Kategori</th><th class="p-2.5">Nama</th><th class="p-2.5">Jumlah</th><th class="p-2.5">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($facilities as $f): ?>
                        <tr>
                            <td class="p-2.5 capitalize text-emerald-700 font-medium"><?= Security::e($f['category']) ?></td>
                            <td class="p-2.5 font-semibold"><?= Security::e($f['name']) ?></td>
                            <td class="p-2.5"><?= (int) $f['quantity'] ?></td>
                            <td class="p-2.5">
                                <form method="POST" action="/admin/facilities/delete" data-confirm="Hapus fasilitas?">
                                    <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
                                    <button type="submit" class="text-xs text-rose-600 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>