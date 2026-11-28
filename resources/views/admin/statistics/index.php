<?php
use App\Core\Security;
$domains = ['semua', 'pemerintahan', 'kependudukan', 'agama', 'pendidikan', 'kesehatan', 'pertanian', 'peternakan', 'ekonomi', 'infrastruktur'];
?>
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <h2 class="font-bold mb-3">+ Tambah Item Statistik Baru</h2>
        <form method="POST" action="/admin/statistics/store" class="grid sm:grid-cols-6 gap-3 text-sm">
            <?= Security::csrfField() ?>
            <select name="domain" class="px-3 py-2 border border-slate-300 rounded-xl">
                <?php foreach (array_slice($domains, 1) as $d): ?>
                    <option value="<?= $d ?>"><?= ucfirst($d) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="sub_group" required placeholder="Sub-grup (mis: Ternak)" class="px-3 py-2 border border-slate-300 rounded-xl">
            <input type="text" name="label" required placeholder="Label Data" class="sm:col-span-2 px-3 py-2 border border-slate-300 rounded-xl">
            <input type="number" step="0.01" name="value_number" required placeholder="Nilai" class="px-3 py-2 border border-slate-300 rounded-xl">
            <div class="flex gap-2">
                <input type="text" name="unit" value="Orang" required class="w-20 px-2 py-2 border border-slate-300 rounded-xl">
                <button type="submit" class="flex-1 bg-emerald-600 text-white font-bold rounded-xl px-3">Tambah</button>
            </div>
        </form>
    </div>

    <div class="flex justify-end"><a href="/admin/statistics/export" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-xl shadow-sm">&#11015; Unduh Data Statistik (Excel/CSV)</a></div>
    <div class="flex flex-wrap gap-1.5">
        <?php foreach ($domains as $d): ?>
            <a href="/admin/statistics?domain=<?= $d ?>" class="px-3 py-1.5 rounded-full text-xs font-semibold <?= $domainFilter === $d ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700' ?>"><?= ucfirst($d) ?></a>
        <?php endforeach; ?>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50"><tr><th class="p-2.5">Domain</th><th class="p-2.5">Label Data</th><th class="p-2.5">Nilai</th><th class="p-2.5">Satuan</th><th class="p-2.5">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td class="p-2.5 text-xs uppercase font-bold text-emerald-700"><?= Security::e($it['domain']) ?><br><span class="text-slate-400 font-normal"><?= Security::e($it['sub_group']) ?></span></td>
                        <td class="p-2.5" colspan="3">
                            <form method="POST" action="/admin/statistics/update" class="flex flex-wrap items-center gap-2">
                                <?= Security::csrfField() ?>
                                <input type="hidden" name="id" value="<?= (int) $it['id'] ?>">
                                <input type="hidden" name="redirect_domain" value="<?= Security::e($domainFilter) ?>">
                                <input type="text" name="label" value="<?= Security::e($it['label']) ?>" class="flex-1 min-w-[180px] px-2.5 py-1.5 border border-slate-300 rounded-lg text-sm">
                                <input type="number" step="0.01" name="value_number" value="<?= Security::e($it['value_number']) ?>" class="w-28 px-2.5 py-1.5 border border-slate-300 rounded-lg text-sm font-bold">
                                <input type="text" name="unit" value="<?= Security::e($it['unit']) ?>" class="w-24 px-2.5 py-1.5 border border-slate-300 rounded-lg text-sm">
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg">Simpan</button>
                            </form>
                        </td>
                        <td class="p-2.5">
                            <form method="POST" action="/admin/statistics/delete" data-confirm="Hapus item statistik ini?">
                                <?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $it['id'] ?>">
                                <button type="submit" class="text-xs text-rose-600 font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>