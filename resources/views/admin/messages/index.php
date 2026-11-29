<?php
use App\Core\Security;
?>
<div class="flex justify-end mb-4">
    <a href="/admin/messages/export" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-sm">
        &#11015; Unduh Laporan Aspirasi (Excel/CSV)
    </a>
</div>

<div class="space-y-4">
    <?php if (empty($messages)): ?>
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
            Belum ada pesan atau pengaduan warga yang masuk.
        </div>
    <?php endif; ?>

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
                        Pengirim: <?= Security::e($m['sender_name']) ?> (<?= Security::e($m['sender_contact']) ?>) • Kategori: <?= Security::e($m['category']) ?> • Dikirim: <strong><?= Security::e(date('d M Y, H:i', strtotime($m['created_at']))) ?> WIB</strong>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0"><span class="h-fit text-xs uppercase font-bold px-3 py-1 rounded-full bg-slate-100"><?= Security::e($m['status']) ?></span><form method="POST" action="/admin/messages/delete" data-confirm="Hapus tiket pengaduan ini permanen?"><?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $m['id'] ?>"><button type="submit" class="text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-2.5 py-1 rounded-full">Hapus</button></form></div>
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

            <?php if (!empty($m['evidence_image'])): ?>
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button"
                                data-admin-view-img
                                data-src="<?= Security::e($m['evidence_image']) ?>"
                                data-title="<?= Security::e($m['ticket_code'] . ' — ' . $m['subject']) ?>"
                                data-sender="<?= Security::e('Pelapor: ' . $m['sender_name']) ?>"
                                data-filename="<?= Security::e('bukti-' . $m['ticket_code'] . '.jpg') ?>"
                                class="shrink-0 group relative overflow-hidden rounded-xl border border-slate-300 focus:outline-none">
                            <img src="<?= Security::e($m['evidence_image']) ?>" alt="Thumbnail Bukti" class="w-24 h-16 sm:w-28 sm:h-20 object-cover group-hover:scale-105 transition">
                        </button>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-800">Lampiran Bukti Foto Lapangan</div>
                            <p class="text-[11px] text-slate-500 mt-0.5">Klik gambar atau tombol di samping untuk memperbesar.</p>
                        </div>
                    </div>
                    <button type="button"
                            data-admin-view-img
                            data-src="<?= Security::e($m['evidence_image']) ?>"
                            data-title="<?= Security::e($m['ticket_code'] . ' — ' . $m['subject']) ?>"
                            data-sender="<?= Security::e('Pelapor: ' . $m['sender_name']) ?>"
                            data-filename="<?= Security::e('bukti-' . $m['ticket_code'] . '.jpg') ?>"
                            class="w-full sm:w-auto min-h-[40px] bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2 rounded-xl shrink-0">
                        Lihat Gambar Penuh
                    </button>
                </div>
            <?php else: ?>
                <div class="text-xs text-slate-400 italic px-1">Tidak ada lampiran gambar pada tiket ini.</div>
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

<!-- MODAL LIGHTBOX LIHAT GAMBAR BUKTI LAPANGAN -->
<div id="admin-img-modal" class="hidden fixed inset-0 z-50 bg-black/80 items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl">
        <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-b border-slate-200">
            <div class="min-w-0">
                <h3 id="admin-img-title" class="font-bold text-slate-900 text-sm sm:text-base truncate"></h3>
                <p id="admin-img-sender" class="text-xs text-slate-500 truncate"></p>
            </div>
            <button id="admin-img-close" type="button" class="min-w-[36px] min-h-[36px] flex items-center justify-center rounded-full hover:bg-slate-100 text-2xl leading-none text-slate-600">&times;</button>
        </div>
        <div class="bg-slate-950 flex items-center justify-center p-2">
            <img id="admin-img-preview" src="" alt="Bukti Foto Lapangan" class="max-w-full max-h-[70vh] object-contain">
        </div>
        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
            <a id="admin-img-download" href="#" download="bukti-laporan.jpg" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl">Unduh Foto</a>
            <button id="admin-img-close-btn" type="button" class="bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold px-4 py-2 rounded-xl">Tutup</button>
        </div>
    </div>
</div>