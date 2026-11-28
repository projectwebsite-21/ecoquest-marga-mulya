<?php
use App\Core\Security;
?>
<footer class="bg-slate-900 text-slate-300 mt-16 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <img src="/assets/img/logo-desa.png" alt="Logo" class="w-9 h-9 object-contain">
                <span class="text-lg font-bold text-white"><?= Security::e($settings['nama_desa'] ?? 'Desa Marga Mulya') ?></span>
            </div>
            <p class="text-sm text-slate-400 leading-relaxed"><?= Security::e($settings['deskripsi_singkat'] ?? '') ?></p>
        </div>
        <div>
            <h3 class="text-white font-semibold mb-3">Navigasi Cepat</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="/profil-desa" class="hover:text-emerald-400">Profil & Geografis Desa</a></li>
                <li><a href="/informasi-desa" class="hover:text-emerald-400">Informasi & Statistik Warga</a></li>
                <li><a href="/potensi-desa" class="hover:text-emerald-400">Wisata Pesisir & Etalase UMKM</a></li>
                <li><a href="/kegiatan" class="hover:text-emerald-400">Agenda & Organisasi Rutin</a></li>
                <li><a href="/kontak" class="hover:text-emerald-400">Layanan Aspirasi Warga</a></li>
            </ul>
        </div>
        <div>
            <h3 class="text-white font-semibold mb-3">Kontak Pemerintah Desa</h3>
            <p class="text-sm text-slate-400 mb-2"><?= Security::e($settings['alamat_kantor'] ?? '') ?></p>
            <p class="text-sm text-emerald-400">Telp/WA: <?= Security::e($settings['telepon_desa'] ?? '') ?></p>
            <p class="text-sm text-slate-400">Email: <?= Security::e($settings['email_desa'] ?? '') ?></p>
        </div>
    </div>
    <div class="border-t border-slate-800/80 bg-slate-950/40 py-3 px-4 text-center text-[11px] text-slate-400">
        <strong>Sumber Data &amp; Atribusi Aset:</strong> Data Wilayah BPS &amp; Disdukcapil Kab. Tangerang, Indeks Kemendes PDTT, Cuaca Open-Meteo API, Peta Esri &amp; OpenStreetMap, Ikon Lucide, serta Foto CC/Gratis (Unsplash &amp; Wikimedia Commons).
    </div>
    <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
        &copy; <?= date('Y') ?> <?= Security::e($settings['nama_desa'] ?? 'Desa Marga Mulya') ?> • EcoQuest IIT Challenge 2026
    </div>
</footer>