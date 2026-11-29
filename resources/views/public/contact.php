<?php
use App\Core\Security;
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6 sm:space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-2">Kontak, Aspirasi &amp; Usulan Pembaruan Data</h1>
        <p class="text-sm sm:text-base text-slate-600">Hubungi Balai Desa Marga Mulya, laporkan kondisi lapangan, atau usulkan pembaruan data statistik (akan tampil setelah disetujui Admin Desa).</p>
    </div>

    <?php if (!empty($flashSuccess)): ?>
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 sm:px-5 py-3.5 sm:py-4 rounded-2xl font-medium text-sm break-words"><?= Security::e($flashSuccess) ?></div>
    <?php endif; ?>
    <?php if (!empty($flashError)): ?>
        <div class="bg-rose-50 border border-rose-300 text-rose-900 px-4 sm:px-5 py-3.5 sm:py-4 rounded-2xl font-medium text-sm break-words"><?= Security::e($flashError) ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 sm:gap-8">
        <div class="lg:col-span-2 min-w-0 space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm space-y-3 text-sm break-words">
                <h2 class="text-lg sm:text-xl font-bold text-slate-900">Kantor Pemerintah Desa</h2>
                <p><span class="font-semibold block text-slate-800">Alamat:</span> <?= Security::e($settings['alamat_kantor'] ?? '') ?></p>
                <p><span class="font-semibold block text-slate-800">Telepon / WhatsApp:</span> <?= Security::e($settings['telepon_desa'] ?? '') ?></p>
                <p><span class="font-semibold block text-slate-800">Email:</span> <?= Security::e($settings['email_desa'] ?? '') ?></p>
                <p><span class="font-semibold block text-slate-800">Jam Pelayanan:</span> <?= Security::e($settings['jam_layanan'] ?? '') ?></p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm min-w-0">
                <h2 class="text-lg font-bold text-slate-900 mb-2">Lacak Status Tiket Aspirasi</h2>
                <p class="text-xs text-slate-500 mb-3">Contoh kode tiket: <code class="bg-slate-100 px-1.5 py-0.5 rounded">EQ-2026-001</code></p>
                <form method="GET" action="/kontak" class="flex flex-col sm:flex-row gap-2.5 mb-4">
                    <input type="text" name="ticket" value="<?= Security::e($ticketQuery) ?>" placeholder="Masukkan kode tiket..." class="w-full sm:flex-1 min-w-0 px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm">
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] bg-slate-800 hover:bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shrink-0">Lacak</button>
                </form>
                <?php if ($trackedMessage): ?>
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm space-y-2 min-w-0">
                        <div class="flex flex-wrap justify-between items-center gap-2">
                            <span class="font-bold text-slate-900"><?= Security::e($trackedMessage['ticket_code']) ?></span>
                            <span class="text-xs uppercase font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800"><?= Security::e($trackedMessage['status']) ?></span>
                        </div>
                        <div class="text-[11px] text-slate-500">Dikirim: <?= Security::e(date('d M Y, H:i', strtotime($trackedMessage['created_at']))) ?> WIB</div><div class="font-semibold text-slate-800 break-words"><?= Security::e($trackedMessage['subject']) ?></div>
                        <?php if (!empty($trackedMessage['stat_label'])): ?>
                            <div class="text-xs bg-amber-50 border border-amber-200 p-2.5 rounded-lg text-amber-900 break-words">
                                <strong>Usulan Data:</strong> <?= Security::e($trackedMessage['stat_label']) ?> &rarr;
                                <strong><?= Security::e($trackedMessage['proposed_value']) ?> <?= Security::e($trackedMessage['stat_unit']) ?></strong>
                                (Status: <strong class="uppercase"><?= Security::e($trackedMessage['approval_status']) ?></strong>)
                            </div>
                        <?php endif; ?>
                        <p class="text-slate-600 text-xs break-words"><?= nl2br(Security::e($trackedMessage['message'])) ?></p>
                        <?php if (!empty($trackedMessage['attachment_url'])): ?>
                            <div class="pt-1">
                                <div class="text-[11px] font-semibold text-slate-500 mb-1">Bukti Foto Lapangan:</div>
                                <a href="<?= Security::e($trackedMessage['attachment_url']) ?>" target="_blank" class="inline-block">
                                    <img src="<?= Security::e($trackedMessage['attachment_url']) ?>" alt="Bukti Lapangan" class="h-28 w-auto rounded-xl border border-slate-200 object-cover">
                                </a>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($trackedMessage['admin_reply'])): ?>
                            <div class="mt-2 pt-2 border-t border-slate-200 text-xs text-emerald-800 break-words">
                                <strong>Tanggapan Admin Desa:</strong><br><?= nl2br(Security::e($trackedMessage['admin_reply'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php elseif ($ticketQuery !== ''): ?>
                    <p class="text-xs text-rose-600">Kode tiket tidak ditemukan.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="lg:col-span-3 min-w-0 bg-white border border-slate-200 rounded-2xl p-5 sm:p-8 shadow-sm">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">Formulir Aspirasi, Laporan &amp; Usulan Data</h2>
            <form method="POST" action="/kontak" enctype="multipart/form-data" class="space-y-4">
                <?= Security::csrfField() ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="min-w-0">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap / Jabatan (RT/RW) *</label>
                        <input type="text" name="sender_name" required class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-emerald-600">
                    </div>
                    <div class="min-w-0">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">No. HP / WhatsApp / Email *</label>
                        <input type="text" name="sender_contact" required class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-emerald-600">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="min-w-0">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori Pesan *</label>
                        <select id="contact-category" name="category" class="w-full max-w-full min-w-0 px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm bg-white">
                            <option value="layanan_umum">Layanan Umum &amp; Surat</option>
                            <option value="infrastruktur">Laporan Infrastruktur / Jalan</option>
                            <option value="usulan_data">Usulan Pembaruan Data Statistik (Butuh ACC Admin)</option>
                            <option value="wisata_umkm">Pendaftaran UMKM / Info Wisata</option>
                            <option value="lingkungan">Lingkungan &amp; Kebersihan Pesisir</option>
                            <option value="saran">Saran &amp; Masukan</option>
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Judul / Subjek *</label>
                        <input type="text" name="subject" required placeholder="Contoh: Pembaruan data jalan rusak RW 02" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-emerald-600">
                    </div>
                </div>

                <div id="data-proposal-box" class="hidden bg-amber-50 border border-amber-300 rounded-2xl p-4 space-y-3 min-w-0">
                    <div class="text-xs font-bold text-amber-900 uppercase">Formulir Usulan Perubahan Data Statistik (Menunggu Persetujuan Admin)</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2 min-w-0">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Data yang Ingin Diperbarui</label>
                            <select name="target_statistic_id" class="w-full max-w-full min-w-0 px-3 py-2.5 border border-amber-300 rounded-xl text-sm bg-white">
                                <option value="">-- Pilih Item Statistik --</option>
                                <?php foreach ($statisticsList as $st): ?>
                                    <option value="<?= (int) $st['id'] ?>">
                                        [<?= strtoupper(Security::e($st['domain'])) ?>] <?= Security::e($st['label']) ?> (Saat ini: <?= Security::e($st['value_number']) ?> <?= Security::e($st['unit']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="min-w-0">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Angka Baru Usulan</label>
                            <input type="number" step="0.01" name="proposed_value" placeholder="Misal: 390" class="w-full px-3 py-2.5 border border-amber-300 rounded-xl text-sm bg-white">
                        </div>
                    </div>
                </div>

                <div class="min-w-0 space-y-3">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Isi Pesan / Alasan &amp; Bukti Lapangan *</label>
                        <textarea name="message" rows="4" required placeholder="Jelaskan detail laporan atau alasan pembaruan data..." class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:border-emerald-600"></textarea>
                    </div>

                    <!-- TAMBAH GAMBAR / CHOOSE FILE BUKTI LAPANGAN -->
                    <div class="bg-slate-50 border border-dashed border-slate-300 rounded-2xl p-4 space-y-2.5">
                        <label for="evidence-file-input" class="block text-xs sm:text-sm font-semibold text-slate-700">
                            Lampiran Foto Bukti Lapangan (Opsional)
                        </label>
                        <input id="evidence-file-input" type="file" name="attachment_file" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-xs sm:text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                        <p class="text-[11px] text-slate-500">Format JPG, PNG, atau WEBP (maksimal 2 MB). Membantu admin memverifikasi laporan atau usulan data Anda.</p>

                        <div id="evidence-preview-wrap" class="hidden pt-2 flex items-start gap-3">
                            <img id="evidence-preview-img" src="" alt="Preview Bukti" class="h-24 w-auto rounded-xl border border-slate-200 object-cover shadow-sm">
                            <button id="evidence-clear-btn" type="button" class="text-xs font-semibold text-rose-600 hover:underline">Hapus foto</button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full sm:w-auto min-h-[46px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-8 py-3 rounded-xl shadow transition">Kirim Pesan Sekarang</button>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const catSelect = document.getElementById('contact-category');
    const proposalBox = document.getElementById('data-proposal-box');
    const toggleBox = () => {
        if (!catSelect || !proposalBox) return;
        proposalBox.classList.toggle('hidden', catSelect.value !== 'usulan_data');
    };
    catSelect?.addEventListener('change', toggleBox);
    toggleBox();

    const form = document.querySelector('form[action="/kontak"]');
    const submitBtn = form?.querySelector('button[type="submit"]');
    const fileInput = document.getElementById('evidence-file');
    const hiddenData = document.getElementById('evidence-data');
    const prevWrap = document.getElementById('evidence-preview-wrap');
    const prevImg = document.getElementById('evidence-preview-img');
    const clearBtn = document.getElementById('evidence-clear-btn');

    fileInput?.addEventListener('change', () => {
        const f = fileInput.files?.[0];
        if (!f) {
            if (hiddenData) hiddenData.value = '';
            prevWrap?.classList.add('hidden');
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.dataset.origLabel = submitBtn.textContent;
            submitBtn.textContent = 'Memproses gambar...';
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            const rawUrl = String(e.target?.result || '');
            const img = new Image();
            img.onload = () => {
                const maxW = 900;
                const scale = img.width > maxW ? (maxW / img.width) : 1;
                const c = document.createElement('canvas');
                c.width = Math.max(1, Math.round(img.width * scale));
                c.height = Math.max(1, Math.round(img.height * scale));
                c.getContext('2d')?.drawImage(img, 0, 0, c.width, c.height);

                const compressedDataUrl = c.toDataURL('image/jpeg', 0.78);
                if (hiddenData) hiddenData.value = compressedDataUrl;
                if (prevImg) prevImg.src = compressedDataUrl;
                prevWrap?.classList.remove('hidden');

                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = submitBtn.dataset.origLabel || 'Kirim Pesan Sekarang';
                }
            };
            img.onerror = () => {
                if (hiddenData) hiddenData.value = '';
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = submitBtn.dataset.origLabel || 'Kirim Pesan Sekarang';
                }
            };
            img.src = rawUrl;
        };
        reader.readAsDataURL(f);
    });

    clearBtn?.addEventListener('click', () => {
        if (fileInput) fileInput.value = '';
        if (hiddenData) hiddenData.value = '';
        if (prevImg) prevImg.src = '';
        prevWrap?.classList.add('hidden');
    });

    // Jika gambar sudah dikompresi ke hiddenData, matikan fileInput agar Vercel tidak terbebani file mentah besar
    form?.addEventListener('submit', () => {
        if (hiddenData && hiddenData.value !== '' && fileInput) {
            fileInput.disabled = true;
        }
    });
});
</script>