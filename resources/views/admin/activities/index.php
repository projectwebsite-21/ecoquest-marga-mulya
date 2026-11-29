<?php
use App\Core\Security;
?>
<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
        <h2 class="font-bold mb-3">+ Tambah Kegiatan / Organisasi (Data L)</h2>
        <form method="POST" action="/admin/activities/store" enctype="multipart/form-data" class="space-y-3 text-sm">
            <?= Security::csrfField() ?>
            <select name="category" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                <option value="kegiatan_rutin">Kegiatan Rutin</option>
                <option value="organisasi">Organisasi Desa</option>
                <option value="berita">Berita Desa</option>
            </select>
            <input type="text" name="title" required placeholder="Judul Kegiatan / Agenda" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="text" name="organization_name" placeholder="Penyelenggara" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="text" name="schedule_info" placeholder="Jadwal (mis: Setiap Minggu ke-2)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="date" name="event_date" value="<?= date('Y-m-d') ?>" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <textarea name="content" rows="3" required placeholder="Isi penjelasan kegiatan..." class="w-full px-3 py-2 border border-slate-300 rounded-xl"></textarea>
            <input type="text" name="image_url" placeholder="/assets/img/nama-file.jpg (opsional)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="file" name="image_file" accept="image/*" class="w-full text-xs">
            <button type="submit" class="w-full bg-emerald-600 text-white font-bold py-2.5 rounded-xl">Publikasikan</button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-3">
        <?php foreach ($activities as $a): ?>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <form method="POST" action="/admin/activities/update" enctype="multipart/form-data" class="space-y-2 text-sm">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                    <div class="flex flex-wrap items-center gap-2">
                        <img src="<?= Security::e($a['image_url']) ?>" alt="" class="w-12 h-12 rounded-lg object-cover border border-slate-200">
                        <select name="category" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs font-bold uppercase">
                            <option value="kegiatan_rutin" <?= $a['category'] === 'kegiatan_rutin' ? 'selected' : '' ?>>Kegiatan Rutin</option>
                            <option value="organisasi" <?= $a['category'] === 'organisasi' ? 'selected' : '' ?>>Organisasi</option>
                            <option value="berita" <?= $a['category'] === 'berita' ? 'selected' : '' ?>>Berita</option>
                        </select>
                        <input type="text" name="title" value="<?= Security::e($a['title']) ?>" class="flex-1 px-2.5 py-1.5 border border-slate-300 rounded-lg font-bold">
                        <input type="date" name="event_date" value="<?= Security::e($a['event_date']) ?>" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-2">
                        <input type="text" name="organization_name" value="<?= Security::e($a['organization_name']) ?>" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                        <input type="text" name="schedule_info" value="<?= Security::e($a['schedule_info']) ?>" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-2 items-center">
                        <input type="text" name="image_url" value="<?= Security::e($a['image_url']) ?>" class="px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs">
                        <input type="file" name="image_file" accept="image/*" class="text-xs">
                    </div>
                    <textarea name="content" rows="2" class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg text-xs"><?= Security::e($a['content']) ?></textarea>
                    <div class="flex flex-wrap justify-between items-center gap-2 pt-1">
                        <label class="text-xs"><input type="checkbox" name="is_published" <?= $a['is_published'] ? 'checked' : '' ?>> Tampil Publik</label>
                        <div class="flex gap-2">
                            <button type="submit" class="bg-emerald-600 text-white text-xs font-bold px-3 py-1.5 rounded-lg">Update</button>
                </form>
                            <form method="POST" action="/admin/activities/delete" data-confirm="Hapus kegiatan ini?">
                                <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                <button type="submit" class="bg-rose-50 text-rose-600 text-xs font-bold px-3 py-1.5 rounded-lg">Hapus</button>
                            </form>
                        </div>
                    </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>