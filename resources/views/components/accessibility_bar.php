<?php
use App\Core\Security;
?>
<div class="bg-emerald-950 text-emerald-100 text-xs py-2 px-3 sm:px-4 print:hidden">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2 truncate max-w-[45%] sm:max-w-none">
            <span class="truncate"><?= Security::e($settings['kecamatan'] ?? 'Kec. Mauk') ?>, <?= Security::e($settings['kabupaten'] ?? 'Kab. Tangerang') ?></span>
            <span class="hidden md:inline text-emerald-500">|</span>
            <span class="hidden md:inline"><?= Security::e($settings['jam_layanan'] ?? 'Senin - Jumat') ?></span>
        </div>
        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <button id="btn-toggle-lang" type="button" class="px-2.5 py-1 rounded bg-emerald-900 hover:bg-emerald-800 border border-emerald-700 font-semibold" title="Switch Language ID / EN">ID / EN</button>
            <button id="btn-toggle-text" type="button" class="px-2.5 py-1 rounded bg-emerald-900 hover:bg-emerald-800 border border-emerald-700" title="Perbesar / Perkecil Teks">A+</button>
            <button id="btn-toggle-contrast" type="button" class="px-2.5 py-1 rounded bg-emerald-900 hover:bg-emerald-800 border border-emerald-700" title="Mode Kontras Tinggi">Kontras</button>
            <a href="/admin/login" class="px-2.5 py-1 rounded bg-amber-400 text-slate-900 font-semibold hover:bg-amber-300 whitespace-nowrap">Login Admin</a>
        </div>
    </div>
</div>