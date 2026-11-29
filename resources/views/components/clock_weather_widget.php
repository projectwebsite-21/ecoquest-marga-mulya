<?php
use App\Core\Security;

$cwLat  = $settings['koordinat_lat'] ?? '-6.03643';
$cwLng  = $settings['koordinat_lng'] ?? '106.53173';
$cwName = $settings['nama_desa'] ?? 'Desa Marga Mulya';
$cwArea = trim(($settings['kecamatan'] ?? 'Kec. Mauk') . ', ' . ($settings['kabupaten'] ?? 'Kab. Tangerang'), ', ');
?>
<section id="village-live-status"
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 space-y-5 sm:space-y-6"
         data-lat="<?= Security::e($cwLat) ?>"
         data-lng="<?= Security::e($cwLng) ?>"
         data-timezone="Asia/Jakarta">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6 items-stretch">

        <!-- KARTU 1: LIVE CLOCK -->
        <div class="cw-card cw-clock-card t-resize rounded-3xl p-6 sm:p-7 text-white shadow-lg border border-amber-400/30 flex flex-col justify-between gap-5 min-w-0">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amber-400/15 border border-amber-400/40 text-amber-300 flex items-center justify-center shrink-0">
                        <i data-lucide="clock" class="w-5 h-5"></i>
                    </span>
                    <div>
                        <div class="text-[11px] uppercase tracking-wider font-semibold text-amber-300">Waktu Lokal Desa</div>
                        <div class="text-sm font-bold text-white leading-tight"><?= Security::e($cwName) ?></div>
                    </div>
                </div>
                <span id="cw-tz-badge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-400 text-slate-950 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-900 animate-pulse"></span>
                    WIB
                </span>
            </div>

            <div class="my-1">
                <div id="cw-clock-time" class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white tabular-nums leading-none">
                    --:--:--
                </div>
                <div class="mt-3 flex items-center gap-2 text-emerald-100 text-sm sm:text-base font-medium">
                    <i data-lucide="calendar" class="w-4 h-4 text-amber-300 shrink-0"></i>
                    <span id="cw-clock-date">Memuat tanggal...</span>
                </div>
            </div>

            <div class="pt-3 border-t border-white/15 flex flex-wrap items-center justify-between gap-2 text-xs text-emerald-100/85">
                <span class="inline-flex items-center gap-1.5 min-w-0">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-300 shrink-0"></i>
                    <span class="truncate"><?= Security::e($cwArea) ?></span>
                </span>
                <span class="font-mono text-[11px] text-amber-200/90">
                    <?= Security::e($cwLat) ?>, <?= Security::e($cwLng) ?>
                </span>
            </div>
        </div>

        <!-- KARTU 2: LIVE WEATHER -->
        <div class="cw-card cw-weather-card t-resize rounded-3xl p-6 sm:p-7 bg-white/90 backdrop-blur-md border border-emerald-900/15 shadow-lg flex flex-col justify-between gap-4 min-w-0">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-9 h-9 rounded-xl bg-emerald-900 text-amber-300 flex items-center justify-center shrink-0">
                        <i data-lucide="cloud-sun" class="w-5 h-5"></i>
                    </span>
                    <div class="min-w-0">
                        <div class="text-[11px] uppercase tracking-wider font-semibold text-amber-600">Prakiraan Real-Time</div>
                        <div class="text-sm font-bold text-slate-900 truncate">Cuaca <?= Security::e($cwName) ?></div>
                    </div>
                </div>
                <button id="cw-weather-refresh" type="button" title="Perbarui Cuaca"
                        class="min-w-[36px] min-h-[36px] px-2.5 py-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-emerald-50 text-emerald-900 text-xs font-semibold inline-flex items-center gap-1.5 transition shrink-0">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Perbarui</span>
                </button>
            </div>

            <div id="cw-weather-loading" class="space-y-4 py-2">
                <div class="flex items-center justify-between gap-4">
                    <div class="space-y-2 flex-1">
                        <div class="skeleton-shimmer h-10 w-32 rounded-xl"></div>
                        <div class="skeleton-shimmer h-4 w-44 rounded-lg"></div>
                    </div>
                    <div class="skeleton-shimmer w-14 h-14 rounded-2xl shrink-0"></div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="skeleton-shimmer h-14 rounded-2xl"></div>
                    <div class="skeleton-shimmer h-14 rounded-2xl"></div>
                </div>
            </div>

            <div id="cw-weather-error" class="hidden bg-rose-50 border border-rose-200 rounded-2xl p-4 text-sm text-rose-800 space-y-2.5">
                <div class="flex items-start gap-2.5">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                    <div>
                        <div class="font-bold">Data cuaca sedang tidak dapat dimuat</div>
                        <p id="cw-weather-error-msg" class="text-xs text-rose-700 mt-0.5">Gagal terhubung ke layanan Open-Meteo API.</p>
                    </div>
                </div>
                <button id="cw-weather-retry" type="button" class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                    Coba Lagi
                </button>
            </div>

            <div id="cw-weather-content" class="hidden space-y-4 cw-fade-in">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <div id="cw-temp" class="text-4xl sm:text-5xl font-extrabold text-emerald-900 tabular-nums leading-none">
                            --°C
                        </div>
                        <div id="cw-condition" class="mt-2 text-sm sm:text-base font-semibold text-slate-700">
                            --
                        </div>
                    </div>
                    <div id="cw-weather-icon-wrap" class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-900 to-emerald-800 border border-amber-400/40 text-amber-300 flex items-center justify-center shadow-md shrink-0">
                        <i data-lucide="sun" class="w-8 h-8"></i>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="cw-metric-box bg-emerald-50/70 border border-emerald-900/10 rounded-2xl p-3 flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-white border border-emerald-900/10 text-emerald-800 flex items-center justify-center shrink-0">
                            <i data-lucide="droplets" class="w-4 h-4"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[11px] text-slate-500 font-medium">Kelembapan</div>
                            <div id="cw-humidity" class="text-sm sm:text-base font-bold text-slate-900 tabular-nums">--%</div>
                        </div>
                    </div>
                    <div class="cw-metric-box bg-amber-50/70 border border-amber-500/20 rounded-2xl p-3 flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-white border border-amber-500/20 text-amber-600 flex items-center justify-center shrink-0">
                            <i data-lucide="wind" class="w-4 h-4"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[11px] text-slate-500 font-medium">Kecepatan Angin</div>
                            <div id="cw-wind" class="text-sm sm:text-base font-bold text-slate-900 tabular-nums">-- km/j</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                <span>Sumber: Open-Meteo API</span>
                <span id="cw-updated-at">Menunggu pembaruan...</span>
            </div>
        </div>
    </div>

    <!-- KARTU 3 (BAWAH CUACA): JADWAL SHOLAT REAL-TIME DENGAN FONT ARABIC -->
    <div class="cw-card cw-prayer-card t-resize rounded-3xl p-5 sm:p-7 bg-white/95 backdrop-blur-md border border-emerald-900/15 shadow-lg space-y-5 min-w-0">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-10 h-10 rounded-xl bg-emerald-900 text-amber-300 flex items-center justify-center shrink-0 shadow-sm">
                    <i data-lucide="moon-star" class="w-5 h-5"></i>
                </span>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[11px] uppercase tracking-wider font-semibold text-amber-600">Metode Kemenag RI</span>
                        <span class="font-arabic text-base sm:text-lg font-bold text-emerald-800 leading-none" lang="ar">مواقيت الصلاة</span>
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">
                        Jadwal Sholat Wilayah <?= Security::e($cwName) ?>
                    </h3>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <span id="cw-hijri-date" class="text-xs font-semibold px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                    Memuat Hijriah...
                </span>
                <span id="cw-next-prayer" class="text-xs font-bold px-3 py-1.5 rounded-full bg-amber-100 text-amber-900 border border-amber-300">
                    --
                </span>
            </div>
        </div>

        <!-- LOADING STATE JADWAL SHOLAT -->
        <div id="cw-prayer-loading" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <?php for ($i = 0; $i < 6; $i++): ?>
                <div class="skeleton-shimmer h-28 rounded-2xl"></div>
            <?php endfor; ?>
        </div>

        <!-- ERROR STATE JADWAL SHOLAT -->
        <div id="cw-prayer-error" class="hidden bg-rose-50 border border-rose-200 rounded-2xl p-4 text-sm text-rose-800 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <span id="cw-prayer-error-msg">Gagal memuat jadwal sholat real-time dari server.</span>
            </div>
            <button id="cw-prayer-retry" type="button" class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                Coba Lagi
            </button>
        </div>

        <!-- GRID 6 WAKTU SHOLAT DENGAN FONT ARABIC -->
        <div id="cw-prayer-grid" class="hidden grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 cw-fade-in"></div>

        <div class="pt-3 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
            <span>Sumber: AlAdhan API (Metode Kemenag RI)</span>
            <span>Koordinat: <?= Security::e($cwLat) ?>, <?= Security::e($cwLng) ?> (<?= Security::e($cwArea) ?>)</span>
        </div>
    </div>
</section>