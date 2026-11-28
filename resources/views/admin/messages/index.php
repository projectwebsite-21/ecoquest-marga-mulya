<?php
use App\Core\Security;
?>
<div class="flex justify-end mb-4"><a href="/admin/messages/export" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-sm">&#11015; Unduh Laporan Aspirasi (Excel/CSV)</a></div>
<div class="space-y-4">
    <?php foreach ($messages as $m): ?>
        <div class="bg-white rounded-2xl border <?= $m['approval_status'] === 'pending' ? 'border-amber-400 ring-2 ring-amber-100' : 'border-slate-200' ?> p-4 sm:p-5 shadow-sm space-y-3 min-w-0">
            <div class="flex flex-wrap justify-between items-start gap-2">
                <div class="min-w-0">
                    <span class="font-extrabold text-emerald-800"><?= Security::e($m['ticket_code']) ?></span> •
                    <span class="font-bold text-slate-900 break-words"><?= Security::e($m['subject']) ?></span>
                    <?php if (!empty($m['target_statistic_id'])): ?>
                        <span class="inline-block ml-1 text-[11px] font-bold uppercase px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Usulan Update Data</span>
                    <?php endif; ?>
                    <div class="text-xs text-slate-500 mt-1 break-words">
                        Pengirim: <?= Security::e($m['sender_name']) ?> (<?= Security::e($m['sender_contact']) ?>) • Kategori: <?= Security::e($m['category']) ?>
                    </div>
                </div>
                <span class="h-fit text-xs uppercase font-bold px-3 py-1 rounded-full bg-slate-100 shrink-0"><?= Security::e($m['status']) ?></span>
            </div>

            <?php if (!empty($m['target_statistic_id']) && !empty($m['stat_label'])): ?>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3 min-w-0">
                    <div class="min-w-0 break-words">
                        <div class="text-xs font-bold text-amber-900 uppercase">Perbandingan Data ([<?= Security::e($m['stat_domain']) ?>] <?= Security::e($m['stat_label']) ?>):</div>
                        <div class="mt-1">
                            Nilai Saat Ini: <strong class="text-slate-700"><?= Security::e($m['current_stat_value']) ?> <?= Security::e($m['stat_unit']) ?></strong>
                            &nbsp;&rarr;&nbsp;
                            Usulan Pengunjung: <strong class="text-emerald-700 text-base"><?= Security::e($m['proposed_value']) ?> <?= Security::e($m['stat_unit']) ?></strong>
                        </div>
                    </div>
                    <span class="w-fit text-xs font-bold uppercase px-2.5 py-1 rounded-full shrink-0 <?= $m['approval_status'] === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($m['approval_status'] === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-200 text-amber-900') ?>">
                        Status: <?= Security::e($m['approval_status']) ?>
                    </span>
                </div>
            <?php endif; ?>

            <p class="text-sm text-slate-700 bg-slate-50 p-3 rounded-xl break-words"><?= nl2br(Security::e($m['message'])) ?></p>
            <?php if (!empty($m['attachment_url'])): ?>
                <div class="pt-1">
                    <div class="text-xs font-semibold text-slate-500 mb-1">Lampiran Foto Bukti Lapangan:</div>
                    <a href="<?= Security::e($m['attachment_url']) ?>" target="_blank" class="inline-block">
                        <img src="<?= Security::e($m['attachment_url']) ?>" alt="Bukti Warga" class="max-h-48 w-auto rounded-xl border border-slate-200 object-cover shadow-sm">
                    </a>
                </div>
            <?php endif; ?>

            <?php if ($m['approval_status'] === 'pending'): ?>
                <form method="POST" class="flex flex-col sm:flex-row gap-2.5">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                    <input type="text" name="admin_reply" value="<?= Security::e($m['admin_reply']) ?>" placeholder="Catatan persetujuan / penolakan untuk pelapor..." class="w-full sm:flex-1 min-w-0 px-3 py-2.5 border border-slate-300 rounded-xl text-sm">
                    <button type="submit" formaction="/admin/messages/approve" class="w-full sm:w-auto min-h-[44px] bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-4 py-2.5 rounded-xl shrink-0">
                        &check; Setujui &amp; Terapkan Data
                    </button>
                    <button type="submit" formaction="/admin/messages/reject" class="w-full sm:w-auto min-h-[44px] bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold px-4 py-2.5 rounded-xl shrink-0">
                        &times; Tolak
                    </button>
                </form>
            <?php else: ?>
                <form method="POST" action="/admin/messages/reply" class="flex flex-col sm:flex-row gap-2.5">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                    <select name="status" class="w-full sm:w-auto px-3 py-2.5 border border-slate-300 rounded-xl text-sm bg-white">
                        <option value="baru" <?= $m['status'] === 'baru' ? 'selected' : '' ?>>Baru</option>
                        <option value="diproses" <?= $m['status'] === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                        <option value="selesai" <?= $m['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                    <input type="text" name="admin_reply" value="<?= Security::e($m['admin_reply']) ?>" placeholder="Tulis balasan resmi desa..." class="w-full sm:flex-1 min-w-0 px-3 py-2.5 border border-slate-300 rounded-xl text-sm">
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl shrink-0">Simpan Balasan</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>