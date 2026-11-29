<?php
use App\Core\Security;
?>
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold mb-3">+ Tambah Foto Galeri</h2>
        <form method="POST" action="/admin/galleries/store" enctype="multipart/form-data" class="space-y-3 text-sm">
            <?= Security::csrfField() ?>
            <input type="text" name="title" required placeholder="Judul Foto" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <select name="category" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <option value="wisata">Wisata</option><option value="lingkungan">Lingkungan</option>
                <option value="umkm">UMKM</option><option value="kegiatan">Kegiatan</option>
                <option value="infrastruktur">Infrastruktur</option><option value="budaya">Budaya</option>
            </select>
            <input type="date" name="taken_at" value="<?= date('Y-m-d') ?>" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="text" name="media_url" placeholder="URL Gambar (atau upload di bawah)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="file" name="image_file" accept="image/*" class="w-full text-xs">
            <textarea name="caption" rows="2" placeholder="Keterangan singkat..." class="w-full px-3 py-2 border border-slate-300 rounded-xl"></textarea>
            <button type="submit" class="w-full bg-emerald-600 text-white font-bold py-2.5 rounded-xl">Simpan ke Galeri</button>
        </form>
    </div>

    <div class="lg:col-span-2 grid sm:grid-cols-2 gap-4 h-fit">
        <?php foreach ($galleries as $g): ?>
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <img src="<?= Security::e($g['media_url']) ?>" alt="" class="w-full h-36 object-cover">
                <div class="p-3 space-y-2 text-xs">
                    <form method="POST" action="/admin/galleries/update" enctype="multipart/form-data" class="space-y-2">
                        <?= Security::csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $g['id'] ?>">
                        <input type="text" name="title" value="<?= Security::e($g['title']) ?>" class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg font-bold">
                        <div class="grid grid-cols-2 gap-1.5">
                            <select name="category" class="px-2 py-1.5 border border-slate-300 rounded-lg">
                                <?php foreach (['wisata','lingkungan','umkm','kegiatan','infrastruktur','budaya'] as $c): ?>
                                    <option value="<?= $c ?>" <?= $g['category'] === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="date" name="taken_at" value="<?= Security::e($g['taken_at']) ?>" class="px-2 py-1.5 border border-slate-300 rounded-lg">
                        </div>
                        <input type="text" name="media_url" value="<?= Security::e($g['media_url']) ?>" class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg">
                        <input type="file" name="image_file" accept="image/*" class="w-full text-[11px]">
                        <textarea name="caption" rows="2" class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg"><?= Security::e($g['caption']) ?></textarea>
                        <div class="flex justify-between gap-2 pt-1">
                            <button type="submit" class="bg-emerald-600 text-white font-bold px-3 py-1.5 rounded-lg">Update</button>
                    </form>
                            <form method="POST" action="/admin/galleries/delete" data-confirm="Hapus foto galeri ini?">
                                <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $g['id'] ?>">
                                <button type="submit" class="bg-rose-50 text-rose-600 font-bold px-3 py-1.5 rounded-lg">Hapus</button>
                            </form>
                        </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>