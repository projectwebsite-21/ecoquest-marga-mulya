<?php
use App\Core\Security;
$adminTabs = ['semua' => 'Semua', 'wisata' => 'Wisata (K)', 'umkm' => 'UMKM (M)', 'budaya' => 'Budaya (J)'];
$badgeColors = ['wisata' => 'bg-sky-100 text-sky-800', 'budaya' => 'bg-purple-100 text-purple-800', 'umkm' => 'bg-amber-100 text-amber-800'];
?>
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold mb-3">+ Tambah Wisata / Budaya / UMKM</h2>
        <form method="POST" action="/admin/potentials/store" enctype="multipart/form-data" class="space-y-3 text-sm">
            <?= Security::csrfField() ?>
            <select name="type" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <option value="umkm">UMKM & Produk Lokal (M)</option>
                <option value="wisata">Wisata Desa (K)</option>
                <option value="budaya">Budaya & Kesenian (J)</option>
            </select>
            <input type="text" name="title" required placeholder="Judul Potensi / Nama Produk" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="text" name="price_info" placeholder="Harga / Tiket (mis: Rp 25.000)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="text" name="contact_wa" placeholder="No. WA Penjual (62812...)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="text" name="address_location" placeholder="Lokasi / RW" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <textarea name="description" rows="3" required placeholder="Deskripsi lengkap..." class="w-full px-3 py-2 border border-slate-300 rounded-xl"></textarea>
            <input type="text" name="image_url" placeholder="/assets/img/nama-file.jpg" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="file" name="image_file" accept="image/*" class="w-full text-xs">
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_featured" checked> Tampilkan di Beranda (Unggulan)</label>
            <button type="submit" class="w-full bg-emerald-600 text-white font-bold py-2.5 rounded-xl">Simpan Potensi</button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-3">
        <div class="flex flex-wrap gap-2 pb-1">
            <?php foreach ($adminTabs as $k => $lbl): ?>
                <a href="/admin/potentials?type=<?= $k ?>" class="px-3.5 py-1.5 rounded-full text-xs font-bold <?= ($typeFilter ?? 'semua') === $k ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700' ?>"><?= $lbl ?></a>
            <?php endforeach; ?>
        </div>

        <?php foreach ($potentials as $p): ?>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <form method="POST" action="/admin/potentials/update" enctype="multipart/form-data" class="space-y-2 text-sm">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <div class="flex flex-wrap items-center gap-2">
                        <img src="<?= Security::e($p['image_url']) ?>" alt="" class="w-12 h-12 rounded-lg object-cover border border-slate-200">
                        <select name="type" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs font-bold uppercase <?= $badgeColors[$p['type']] ?? '' ?>">
                            <option value="umkm" <?= $p['type'] === 'umkm' ? 'selected' : '' ?>>UMKM</option>
                            <option value="wisata" <?= $p['type'] === 'wisata' ? 'selected' : '' ?>>Wisata</option>
                            <option value="budaya" <?= $p['type'] === 'budaya' ? 'selected' : '' ?>>Budaya</option>
                        </select>
                        <input type="text" name="title" value="<?= Security::e($p['title']) ?>" class="flex-1 px-2.5 py-1.5 border border-slate-300 rounded-lg font-bold">
                        <input type="text" name="price_info" value="<?= Security::e($p['price_info']) ?>" class="w-36 px-2.5 py-1.5 border border-slate-300 rounded-lg">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-2">
                        <input type="text" name="contact_wa" value="<?= Security::e($p['contact_wa']) ?>" placeholder="WA" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                        <input type="text" name="address_location" value="<?= Security::e($p['address_location']) ?>" placeholder="Lokasi" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-2 items-center">
                        <input type="text" name="image_url" value="<?= Security::e($p['image_url']) ?>" placeholder="/assets/img/foto.jpg" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                        <input type="file" name="image_file" accept="image/*" class="text-xs">
                    </div>
                    <textarea name="description" rows="2" class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs"><?= Security::e($p['description']) ?></textarea>
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                        <div class="flex gap-4 text-xs">
                            <label><input type="checkbox" name="is_featured" <?= $p['is_featured'] ? 'checked' : '' ?>> Unggulan</label>
                            <label><input type="checkbox" name="is_published" <?= $p['is_published'] ? 'checked' : '' ?>> Tampil Publik</label>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="bg-emerald-600 text-white text-xs font-bold px-3 py-1.5 rounded-lg">Update</button>
                </form>
                            <form method="POST" action="/admin/potentials/delete" data-confirm="Hapus item potensi ini?">
                                <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="bg-rose-50 text-rose-600 text-xs font-bold px-3 py-1.5 rounded-lg">Hapus</button>
                            </form>
                        </div>
                    </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>