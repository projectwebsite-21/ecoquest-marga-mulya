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
                <div class="p-3 flex justify-between items-start gap-2">
                    <div>
                        <div class="text-xs font-bold uppercase text-emerald-700"><?= Security::e($g['category']) ?></div>
                        <div class="font-bold text-sm"><?= Security::e($g['title']) ?></div>
                    </div>
                    <form method="POST" action="/admin/galleries/delete" data-confirm="Hapus foto galeri ini?">
                        <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $g['id'] ?>">
                        <button type="submit" class="text-xs text-rose-600 font-bold">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>