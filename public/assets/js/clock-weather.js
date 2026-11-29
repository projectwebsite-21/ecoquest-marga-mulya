document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('village-live-status');
    if (!root) return;

    const timezone = root.dataset.timezone || 'Asia/Jakarta';
    const latitude = parseFloat(root.dataset.lat || '-6.03643');
    const longitude = parseFloat(root.dataset.lng || '106.53173');

    const getLang = () => (localStorage.getItem('eq_lang') === 'en' ? 'en' : 'id');

    const renderIcons = () => {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    };
    renderIcons();

    // =====================================================
    // 1. MODUL LIVE CLOCK (24 JAM, BERJALAN INDEPENDEN)
    // =====================================================
    const timeEl = document.getElementById('cw-clock-time');
    const dateEl = document.getElementById('cw-clock-date');
    const tzBadgeEl = document.getElementById('cw-tz-badge');

    const tzLabelMap = {
        'Asia/Jakarta': 'WIB',
        'Asia/Pontianak': 'WIB',
        'Asia/Makassar': 'WITA',
        'Asia/Jayapura': 'WIT',
    };
    const tzShort = tzLabelMap[timezone] || 'WIB';
    if (tzBadgeEl) {
        tzBadgeEl.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-emerald-900 animate-pulse"></span>${tzShort}`;
    }

    const updateClock = () => {
        if (!timeEl || !dateEl) return;
        const lang = getLang();
        const now = new Date();

        const timeFmt = new Intl.DateTimeFormat('en-GB', {
            timeZone: timezone,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
        });
        const dateFmt = new Intl.DateTimeFormat(lang === 'en' ? 'en-US' : 'id-ID', {
            timeZone: timezone,
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });

        timeEl.textContent = timeFmt.format(now);
        dateEl.textContent = dateFmt.format(now);
    };

    updateClock();
    setInterval(updateClock, 1000);

    // =====================================================
    // 2. MODUL LIVE WEATHER (OPEN-METEO API, REFRESH 15 MENIT)
    // =====================================================
    const loadingEl   = document.getElementById('cw-weather-loading');
    const errorEl     = document.getElementById('cw-weather-error');
    const errorMsgEl  = document.getElementById('cw-weather-error-msg');
    const contentEl   = document.getElementById('cw-weather-content');
    const tempEl      = document.getElementById('cw-temp');
    const condEl      = document.getElementById('cw-condition');
    const humidityEl  = document.getElementById('cw-humidity');
    const windEl      = document.getElementById('cw-wind');
    const iconWrapEl  = document.getElementById('cw-weather-icon-wrap');
    const updatedEl   = document.getElementById('cw-updated-at');
    const refreshBtn  = document.getElementById('cw-weather-refresh');
    const retryBtn    = document.getElementById('cw-weather-retry');

    let lastWeather = null;
    let lastUpdatedDate = null;

    const mapWmoWeather = (code, isDay, lang) => {
        const c = Number(code);
        const en = lang === 'en';
        if (c === 0) return { label: en ? (isDay ? 'Clear Sky' : 'Clear Night') : (isDay ? 'Cerah' : 'Cerah (Malam)'), icon: isDay ? 'sun' : 'moon' };
        if (c === 1) return { label: en ? 'Mainly Clear' : 'Cerah Berawan', icon: isDay ? 'sun' : 'moon' };
        if (c === 2) return { label: en ? 'Partly Cloudy' : 'Berawan Sebagian', icon: isDay ? 'cloud-sun' : 'cloud-moon' };
        if (c === 3) return { label: en ? 'Overcast / Cloudy' : 'Mendung / Berawan', icon: 'cloud' };
        if (c === 45 || c === 48) return { label: en ? 'Foggy' : 'Berkabut', icon: 'cloud-fog' };
        if (c >= 51 && c <= 57) return { label: en ? 'Drizzle' : 'Gerimis', icon: 'cloud-drizzle' };
        if ((c >= 61 && c <= 67) || (c >= 80 && c <= 82)) return { label: en ? 'Rain' : 'Hujan', icon: 'cloud-rain' };
        if (c >= 95 && c <= 99) return { label: en ? 'Thunderstorm' : 'Hujan Badai / Petir', icon: 'cloud-lightning' };
        return { label: en ? 'Cloudy' : 'Berawan', icon: 'cloud' };
    };

    const renderWeatherDisplay = () => {
        if (!lastWeather) return;
        const lang = getLang();
        const mapped = mapWmoWeather(lastWeather.weather_code, Number(lastWeather.is_day) === 1, lang);
        const dec = lang === 'en' ? '.' : ',';

        tempEl.textContent     = `${lastWeather.temperature_2m.toFixed(1).replace('.', dec)}°C`;
        condEl.textContent     = mapped.label;
        humidityEl.textContent = `${Math.round(Number(lastWeather.relative_humidity_2m))}%`;
        windEl.textContent     = `${Number(lastWeather.wind_speed_10m).toFixed(1).replace('.', dec)} ${lang === 'en' ? 'km/h' : 'km/jam'}`;

        if (iconWrapEl) {
            iconWrapEl.innerHTML = `<i data-lucide="${mapped.icon}" class="w-8 h-8"></i>`;
        }
        if (updatedEl && lastUpdatedDate) {
            const jamUpdate = new Intl.DateTimeFormat('en-GB', {
                timeZone: timezone,
                hour: '2-digit',
                minute: '2-digit',
                hour12: false,
            }).format(lastUpdatedDate);
            updatedEl.textContent = lang === 'en' ? `Updated at ${jamUpdate}` : `Diperbarui pukul ${jamUpdate}`;
        }
        renderIcons();
    };

    const setWeatherState = (state, msg = '') => {
        if (!loadingEl || !errorEl || !contentEl) return;
        loadingEl.classList.toggle('hidden', state !== 'loading');
        errorEl.classList.toggle('hidden', state !== 'error');
        contentEl.classList.toggle('hidden', state !== 'ready');
        if (state === 'error' && errorMsgEl && msg) errorMsgEl.textContent = msg;
    };

    const fetchWeather = async () => {
        if (!loadingEl) return;
        setWeatherState('loading');
        refreshBtn?.classList.add('opacity-60', 'pointer-events-none');

        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 8000);

        try {
            const url = `https://api.open-meteo.com/v1/forecast?latitude=${encodeURIComponent(latitude)}&longitude=${encodeURIComponent(longitude)}&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m,is_day&timezone=${encodeURIComponent(timezone)}&wind_speed_unit=kmh`;
            const response = await fetch(url, { signal: controller.signal });
            clearTimeout(timeoutId);

            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const data = await response.json();
            if (!data?.current || typeof data.current.temperature_2m !== 'number') {
                throw new Error('Incomplete weather data');
            }

            lastWeather = data.current;
            lastUpdatedDate = new Date();
            setWeatherState('ready');
            renderWeatherDisplay();
        } catch (err) {
            clearTimeout(timeoutId);
            const lang = getLang();
            const msg = lang === 'en'
                ? 'Unable to reach Open-Meteo API. Please check your internet connection.'
                : 'Gagal terhubung ke Open-Meteo API. Periksa koneksi internet Anda.';
            setWeatherState('error', msg);
            if (updatedEl) updatedEl.textContent = lang === 'en' ? 'Update failed' : 'Gagal memperbarui';
            renderIcons();
        } finally {
            refreshBtn?.classList.remove('opacity-60', 'pointer-events-none');
        }
    };

    fetchWeather();
    refreshBtn?.addEventListener('click', fetchWeather);
    retryBtn?.addEventListener('click', fetchWeather);
    setInterval(fetchWeather, 15 * 60 * 1000);

    // =====================================================
    // 3. MODUL JADWAL SHOLAT REAL-TIME (ALADHAN KEMENAG RI)
    // =====================================================
    const pLoadingEl = document.getElementById('cw-prayer-loading');
    const pErrorEl   = document.getElementById('cw-prayer-error');
    const pErrMsgEl  = document.getElementById('cw-prayer-error-msg');
    const pGridEl    = document.getElementById('cw-prayer-grid');
    const pRetryBtn  = document.getElementById('cw-prayer-retry');
    const hijriEl    = document.getElementById('cw-hijri-date');
    const nextEl     = document.getElementById('cw-next-prayer');

    let lastPrayerPayload = null;

    const prayerDefs = [
        { key: 'Imsak',   idName: 'Imsak',   enName: 'Imsak',   ar: 'الإمساك', icon: 'sunrise' },
        { key: 'Fajr',    idName: 'Subuh',   enName: 'Fajr',    ar: 'الفجر',   icon: 'cloud-sun' },
        { key: 'Dhuhr',   idName: 'Dzuhur',  enName: 'Dhuhr',   ar: 'الظهر',   icon: 'sun' },
        { key: 'Asr',     idName: 'Ashar',   enName: 'Asr',     ar: 'العصر',   icon: 'sun-medium' },
        { key: 'Maghrib', idName: 'Maghrib', enName: 'Maghrib', ar: 'المغرب',  icon: 'sunset' },
        { key: 'Isha',    idName: 'Isya',    enName: 'Isha',    ar: 'العشاء',  icon: 'moon' },
    ];

    const getNowMinutesInDesa = () => {
        const parts = new Intl.DateTimeFormat('en-GB', {
            timeZone: timezone,
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
        }).formatToParts(new Date());
        const h = Number(parts.find(p => p.type === 'hour')?.value || 0);
        const m = Number(parts.find(p => p.type === 'minute')?.value || 0);
        return h * 60 + m;
    };

    const parseTimeMinutes = (hhmm) => {
        const clean = String(hhmm || '').slice(0, 5);
        const [h, m] = clean.split(':').map(Number);
        return Number.isFinite(h) && Number.isFinite(m) ? (h * 60 + m) : -1;
    };

    const setPrayerState = (state, msg = '') => {
        if (!pLoadingEl || !pErrorEl || !pGridEl) return;
        pLoadingEl.classList.toggle('hidden', state !== 'loading');
        pErrorEl.classList.toggle('hidden', state !== 'error');
        pGridEl.classList.toggle('hidden', state !== 'ready');
        if (state === 'error' && pErrMsgEl && msg) pErrMsgEl.textContent = msg;
    };

    const renderPrayerDisplay = () => {
        if (!lastPrayerPayload || !pGridEl) return;
        const lang = getLang();
        const timings = lastPrayerPayload.timings || {};
        const hijri = lastPrayerPayload.date?.hijri;

        if (hijriEl && hijri) {
            const monthName = lang === 'en' ? (hijri.month?.en || '') : (hijri.month?.ar || hijri.month?.en || '');
            hijriEl.textContent = `${hijri.day} ${monthName} ${hijri.year} H`;
        }

        const nowMins = getNowMinutesInDesa();
        let nextKey = null;
        for (const p of prayerDefs) {
            if (p.key === 'Imsak') continue;
            const mins = parseTimeMinutes(timings[p.key]);
            if (mins > nowMins) {
                nextKey = p.key;
                break;
            }
        }
        if (!nextKey) nextKey = 'Fajr'; // Jika sudah lewat Isya, berikutnya Subuh besok

        const nextDef = prayerDefs.find(p => p.key === nextKey);
        const nextTime = String(timings[nextKey] || '--:--').slice(0, 5);
        if (nextEl && nextDef) {
            const nextName = lang === 'en' ? nextDef.enName : nextDef.idName;
            nextEl.textContent = lang === 'en'
                ? `Next: ${nextName} (${nextTime} ${tzShort})`
                : `Berikutnya: ${nextName} (${nextTime} ${tzShort})`;
        }

        pGridEl.innerHTML = prayerDefs.map((p) => {
            const timeVal = String(timings[p.key] || '--:--').slice(0, 5);
            const label = lang === 'en' ? p.enName : p.idName;
            const isNext = p.key === nextKey;
            const badgeText = lang === 'en' ? 'Next' : 'Berikutnya';

            return `
                <div class="cw-prayer-item ${isNext ? 'is-next' : ''} rounded-2xl p-3.5 sm:p-4 border transition flex flex-col justify-between gap-2 min-w-0">
                    <div class="flex items-center justify-between gap-1">
                        <span class="cw-prayer-icon w-7 h-7 rounded-lg flex items-center justify-center shrink-0">
                            <i data-lucide="${p.icon}" class="w-4 h-4"></i>
                        </span>
                        ${isNext ? `<span class="cw-next-pill text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full">${badgeText}</span>` : ''}
                    </div>
                    <div class="text-center py-1">
                        <div class="font-arabic text-xl sm:text-2xl font-bold leading-snug cw-prayer-ar" lang="ar">${p.ar}</div>
                        <div class="text-xs font-semibold cw-prayer-name mt-0.5">${label}</div>
                    </div>
                    <div class="text-center text-lg sm:text-xl font-extrabold tabular-nums cw-prayer-time pt-1 border-t border-current/10">
                        ${timeVal} <span class="text-[11px] font-semibold opacity-80">${tzShort}</span>
                    </div>
                </div>
            `;
        }).join('');

        renderIcons();
    };

    const fetchPrayerTimes = async () => {
        if (!pLoadingEl) return;
        setPrayerState('loading');

        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 8000);

        try {
            // Tanggal hari ini di zona waktu desa (DD-MM-YYYY)
            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: timezone,
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
            }).formatToParts(new Date());
            const dd = parts.find(p => p.type === 'day')?.value;
            const mm = parts.find(p => p.type === 'month')?.value;
            const yyyy = parts.find(p => p.type === 'year')?.value;

            const url = `https://api.aladhan.com/v1/timings/${dd}-${mm}-${yyyy}?latitude=${encodeURIComponent(latitude)}&longitude=${encodeURIComponent(longitude)}&method=20`;
            const res = await fetch(url, { signal: controller.signal });
            clearTimeout(timeoutId);

            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const json = await res.json();
            if (!json?.data?.timings?.Fajr) throw new Error('Data jadwal sholat tidak lengkap');

            lastPrayerPayload = json.data;
            setPrayerState('ready');
            renderPrayerDisplay();
        } catch (err) {
            clearTimeout(timeoutId);
            const lang = getLang();
            const msg = lang === 'en'
                ? 'Unable to load prayer times from AlAdhan API.'
                : 'Gagal memuat jadwal sholat dari AlAdhan API. Periksa koneksi internet Anda.';
            setPrayerState('error', msg);
            if (hijriEl) hijriEl.textContent = '--';
            if (nextEl) nextEl.textContent = '--';
            renderIcons();
        }
    };

    fetchPrayerTimes();
    pRetryBtn?.addEventListener('click', fetchPrayerTimes);
    setInterval(renderPrayerDisplay, 60 * 1000); // Update highlight sholat berikutnya tiap menit
    setInterval(fetchPrayerTimes, 30 * 60 * 1000); // Sinkronisasi ulang tiap 30 menit

    window.addEventListener('eq:langchange', () => {
        updateClock();
        renderWeatherDisplay();
        renderPrayerDisplay();
    });
});