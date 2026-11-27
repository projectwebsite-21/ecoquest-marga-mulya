<div class="fixed right-3 sm:right-5 z-50 flex flex-col items-end" style="bottom: calc(0.85rem + env(safe-area-inset-bottom));">
    <div id="chatbot-box" class="hidden mb-3 w-[calc(100vw-1.5rem)] sm:w-96 bg-slate-50 border border-slate-200 rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[75dvh]">
        <!-- HEADER CHATBOT -->
        <div class="bg-emerald-700 text-white px-4 py-3 flex items-center justify-between gap-2 shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <!-- Ganti nama file gambar rusa Anda jika berbeda -->
                <img src="/assets/img/maskot-ai1.png" alt="TIMO" onerror="this.style.display='none'" class="w-9 h-9 rounded-full object-cover bg-emerald-800 border border-emerald-400/50 shrink-0">
                <div class="min-w-0">
                    <div class="font-bold text-sm truncate">TIMO - The Timor Deer - Asisten Desa</div>
                    <div class="text-[11px] text-emerald-100 truncate">Terhubung langsung ke data CMS Desa</div>
                </div>
            </div>
            <button id="chatbot-close" type="button" class="min-w-[36px] min-h-[36px] flex items-center justify-center rounded-full hover:bg-emerald-600 text-white/90 hover:text-white text-xl leading-none shrink-0" aria-label="Tutup Chat">&times;</button>
        </div>

        <!-- AREA PESAN (SCROLL HALUS DI HP) -->
        <div id="chatbot-messages" class="p-3 space-y-3 overflow-y-auto overscroll-contain flex-1 min-h-[12rem] max-h-[46dvh] sm:max-h-72 text-sm">
            <div class="bg-white border border-slate-200 text-slate-700 px-3.5 py-2.5 rounded-2xl rounded-bl-sm shadow-sm">
                Halo! Saya TIMO asisten virtual Desa Marga Mulya!. Pilih topik cepat atau ketik pertanyaan Anda:
                <div class="mt-2.5 flex flex-wrap gap-1.5">
                    <button type="button" data-quick-ask="Apa saja wisata pantai dan budaya?" class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1.5 rounded-full hover:bg-emerald-100">Wisata &amp; Budaya</button>
                    <button type="button" data-quick-ask="Apa saja produk UMKM warga?" class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1.5 rounded-full hover:bg-emerald-100">Produk UMKM</button>
                    <button type="button" data-quick-ask="Berapa jumlah penduduk?" class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1.5 rounded-full hover:bg-emerald-100">Data Penduduk</button>
                    <button type="button" data-quick-ask="Bagaimana status Kemendes dan masalah desa?" class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1.5 rounded-full hover:bg-emerald-100">Indeks Kemendes</button>
                    <button type="button" data-quick-ask="Kapan jadwal kegiatan rutin?" class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1.5 rounded-full hover:bg-emerald-100">Jadwal Kegiatan</button>
                </div>
            </div>
        </div>

        <!-- FORM INPUT -->
        <form id="chatbot-form" class="p-2.5 bg-white border-t border-slate-200 flex items-center gap-2 shrink-0">
            <input id="chatbot-input" type="text" placeholder="Tanya info desa..." class="flex-1 min-w-0 text-sm px-3 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-emerald-600" required>
            <button id="chatbot-submit" type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-semibold shrink-0">Kirim</button>
        </form>
    </div>

    <!-- TOMBOL MASKOT MELAYANG RESPONSIF -->
    <button id="chatbot-toggle" type="button" class="group flex flex-col items-center focus:outline-none">
        <!-- Ganti nama file gambar rusa Anda jika berbeda -->
        <img src="/assets/img/maskot-ai1.png" alt="" onerror="this.style.display='none'" class="w-14 h-14 sm:w-20 sm:h-20 object-contain drop-shadow-lg -mb-2 transition-transform duration-200 group-hover:-translate-y-1">
        <span class="bg-emerald-600 group-hover:bg-emerald-700 active:scale-95 text-white px-4 py-2 rounded-full shadow-xl font-bold text-xs sm:text-sm transition">
            Tanya TIMO
        </span>
    </button>
</div>