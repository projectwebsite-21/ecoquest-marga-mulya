document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('village-live-status');
    if (!root) return;

    const timezone = root.dataset.timezone || 'Asia/Jakarta';
    const latitude = parseFloat(root.dataset.lat || '-6.03643');
    const longitude = parseFloat(root.dataset.lng || '106.53173');

    const renderIcons = () => {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    };
    renderIcons();

    // =====================================================
    // 1. MODUL LIVE CLOCK (BERJALAN INDEPENDEN SETIAP 1 DETIK)
    // =====================================================
    const initLiveClock = () => {
        const timeEl = document.getElementById('cw-clock-time');
        const dateEl = document.getElementById('cw-clock-date');
        const tzBadgeEl = document.getElementById('cw-tz-badge');
        if (!timeEl || !dateEl) return;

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

        const timeFormatter = new Intl.DateTimeFormat('id-ID', {
            timeZone: timezone,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false,
        });

        const dateFormatter = new Intl.DateTimeFormat('id-ID', {
            timeZone: timezone,
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });

        const updateClock = () => {
            const now = new Date();
            // Pastikan pemisah jam memakai titik dua standar (HH:MM:SS)
            timeEl.textContent = timeFormatter.format(now).replace(/\./g, ':');
            dateEl.textContent = dateFormatter.format(now);
        };

        updateClock();
        setInterval(updateClock, 1000);
    };

    // =====================================================
    // 2. MODUL LIVE WEATHER (OPEN-METEO API, REFRESH 15 MENIT)
    // =====================================================
    const initLiveWeather = () => {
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

        if (!loadingEl || !errorEl || !contentEl) return;

        // Pemetaan Kode Cuaca WMO Open-Meteo -> Bahasa Indonesia & Lucide Icon
        const mapWmoWeather = (code, isDay) => {
            const c = Number(code);
            if (c === 0) return { label: isDay ? 'Cerah' : 'Cerah (Malam)', icon: isDay ? 'sun' : 'moon' };
            if (c === 1) return { label: 'Cerah Berawan', icon: isDay ? 'sun' : 'moon' };
            if (c === 2) return { label: 'Berawan Sebagian', icon: isDay ? 'cloud-sun' : 'cloud-moon' };
            if (c === 3) return { label: 'Mendung / Berawan', icon: 'cloud' };
            if (c === 45 || c === 48) return { label: 'Berkabut', icon: 'cloud-fog' };
            if (c >= 51 && c <= 57) return { label: 'Gerimis', icon: 'cloud-drizzle' };
            if ((c >= 61 && c <= 67) || (c >= 80 && c <= 82)) return { label: 'Hujan', icon: 'cloud-rain' };
            if (c >= 95 && c <= 99) return { label: 'Hujan Badai / Petir', icon: 'cloud-lightning' };
            return { label: 'Berawan', icon: 'cloud' };
        };

        const setState = (state, msg = '') => {
            loadingEl.classList.toggle('hidden', state !== 'loading');
            errorEl.classList.toggle('hidden', state !== 'error');
            contentEl.classList.toggle('hidden', state !== 'ready');
            if (state === 'error' && errorMsgEl && msg) {
                errorMsgEl.textContent = msg;
            }
        };

        const fetchWeather = async () => {
            setState('loading');
            refreshBtn?.classList.add('opacity-60', 'pointer-events-none');

            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 8000);

            try {
                const url = `https://api.open-meteo.com/v1/forecast?latitude=${encodeURIComponent(latitude)}&longitude=${encodeURIComponent(longitude)}&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m,is_day&timezone=${encodeURIComponent(timezone)}&wind_speed_unit=kmh`;

                const response = await fetch(url, { signal: controller.signal });
                clearTimeout(timeoutId);

                if (!response.ok) {
                    throw new Error(`Server Open-Meteo merespons status ${response.status}.`);
                }

                const data = await response.json();
                const current = data?.current;
                if (!current || typeof current.temperature_2m !== 'number') {
                    throw new Error('Format data cuaca tidak lengkap.');
                }

                const mapped = mapWmoWeather(current.weather_code, Number(current.is_day) === 1);

                tempEl.textContent     = `${current.temperature_2m.toFixed(1).replace('.', ',')}°C`;
                condEl.textContent     = mapped.label;
                humidityEl.textContent = `${Math.round(Number(current.relative_humidity_2m))}%`;
                windEl.textContent     = `${Number(current.wind_speed_10m).toFixed(1).replace('.', ',')} km/jam`;

                if (iconWrapEl) {
                    iconWrapEl.innerHTML = `<i data-lucide="${mapped.icon}" class="w-8 h-8"></i>`;
                }

                if (updatedEl) {
                    const jamUpdate = new Intl.DateTimeFormat('id-ID', {
                        timeZone: timezone,
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false,
                    }).format(new Date()).replace(/\./g, ':');
                    updatedEl.textContent = `Diperbarui pukul ${jamUpdate}`;
                }

                setState('ready');
                renderIcons();
            } catch (err) {
                clearTimeout(timeoutId);
                const msg = err.name === 'AbortError'
                    ? 'Koneksi ke Open-Meteo API timeout. Periksa jaringan internet Anda.'
                    : (err.message || 'Gagal memuat data cuaca aktual.');
                setState('error', msg);
                if (updatedEl) updatedEl.textContent = 'Gagal memperbarui';
                renderIcons();
            } finally {
                refreshBtn?.classList.remove('opacity-60', 'pointer-events-none');
            }
        };

        fetchWeather();
        refreshBtn?.addEventListener('click', fetchWeather);
        retryBtn?.addEventListener('click', fetchWeather);

        // Auto-refresh setiap 15 menit (900.000 ms)
        setInterval(fetchWeather, 15 * 60 * 1000);
    };

    initLiveClock();
    initLiveWeather();
});