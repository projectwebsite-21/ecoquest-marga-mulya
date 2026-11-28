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
    // 1. MODUL LIVE CLOCK (24 JAM, TANGGAL ID / EN OTOMATIS)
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
    // 2. MODUL LIVE WEATHER (OPEN-METEO API, ID / EN)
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

    const setState = (state, msg = '') => {
        if (!loadingEl || !errorEl || !contentEl) return;
        loadingEl.classList.toggle('hidden', state !== 'loading');
        errorEl.classList.toggle('hidden', state !== 'error');
        contentEl.classList.toggle('hidden', state !== 'ready');
        if (state === 'error' && errorMsgEl && msg) {
            errorMsgEl.textContent = msg;
        }
    };

    const fetchWeather = async () => {
        if (!loadingEl) return;
        setState('loading');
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
            setState('ready');
            renderWeatherDisplay();
        } catch (err) {
            clearTimeout(timeoutId);
            const lang = getLang();
            const msg = lang === 'en'
                ? 'Unable to reach Open-Meteo API. Please check your internet connection.'
                : 'Gagal terhubung ke Open-Meteo API. Periksa koneksi internet Anda.';
            setState('error', msg);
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

    // Ikut berubah seketika saat tombol ID/EN ditekan
    window.addEventListener('eq:langchange', () => {
        updateClock();
        renderWeatherDisplay();
    });
});