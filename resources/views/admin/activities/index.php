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
            <input type="text" name="organization_name" placeholder="Penyelenggara (mis: PKK / Karang Taruna)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="text" name="schedule_info" placeholder="Jadwal (mis: Setiap Minggu ke-2)" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <input type="date" name="event_date" value="<?= date('Y-m-d') ?>" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            <textarea name="content" rows="4" required placeholder="Isi penjelasan kegiatan..." class="w-full px-3 py-2 border border-slate-300 rounded-xl"></textarea>
            <input type="file" name="image_file" accept="image/*" class="w-full text-xs">
            <button type="submit" class="w-full bg-emerald-600 text-white font-bold py-2.5 rounded-xl">Publikasikan</button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-3">
        <?php foreach ($activities as $a): ?>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase text-emerald-700"><?= Security::e($a['category']) ?> • <?= Security::e($a['event_date']) ?></span>
                    <h3 class="font-bold text-slate-900"><?= Security::e($a['title']) ?></h3>
                    <p class="text-xs text-amber-700"><?= Security::e($a['organization_name']) ?> — <?= Security::e($a['schedule_info']) ?></p>
                    <p class="text-sm text-slate-600 mt-1"><?= Security::e($a['content']) ?></p>
                </div>
                <form method="POST" action="/admin/activities/delete" data-confirm="Hapus kegiatan ini?">
                    <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                    <button type="submit" class="text-xs text-rose-600 font-bold">Hapus</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>