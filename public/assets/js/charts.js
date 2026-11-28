document.addEventListener('DOMContentLoaded', async () => {
    const chartIds = [
        'chartTicketStats', 'chartKemendesIndex', 'chartVillageProblems',
        'chartLandUse', 'chartLivelihoods', 'chartEducations',
        'chartReligions', 'chartAgriculture', 'chartInfrastructure'
    ];
    const activeWraps = chartIds
        .map(id => document.getElementById(id)?.parentElement)
        .filter(Boolean);

    if (activeWraps.length === 0 || typeof Chart === 'undefined') return;
    Chart.defaults.font.family = "'Inter', sans-serif";
    activeWraps.forEach(w => w.classList.add('skeleton-shimmer'));

    const enLabelMap = {
        'Tata Kelola Pemerintahan Desa (Unggul)': 'Village Governance (Superior)',
        'Dimensi Sosial & Kemasyarakatan (Unggul)': 'Social & Community (Superior)',
        'Dimensi Layanan Dasar': 'Basic Services Dimension',
        'Dimensi Aksesibilitas Wilayah': 'Accessibility Dimension',
        'Dimensi Ekonomi & UMKM': 'Economy & MSME Dimension',
        'Dimensi Lingkungan & Ketahanan Abrasi': 'Environment & Abrasion Resilience',
        'Rumah Tangga Belum Akses Air Bersih Perpipaan': 'No Piped Clean Water',
        'Rumah Belum Memiliki Jamban Sehat (Septic Tank)': 'No Healthy Sanitation',
        'Pencari Kerja Usia Produktif Belum Terserap': 'Unemployed Job Seekers',
        'Hunian Non-Permanen / Prioritas Bedah Rumah': 'Substandard Housing Priority',
        'Persawahan': 'Rice Fields',
        'Perkebunan & Tambak Pesisir': 'Plantations & Coastal Ponds',
        'Pemukiman Warga': 'Residential',
        'Pekarangan': 'Home Yards',
        'Prasarana Umum Lainnya': 'Public Facilities',
        'Taman & Ruang Terbuka': 'Parks & Open Space',
        'Perkuburan': 'Cemetery',
        'Perkantoran Pemerintahan': 'Government Offices',
        'Nelayan & Pembudidaya Tambak': 'Fishermen & Aquaculture',
        'Petani': 'Farmers',
        'Karyawan Swasta': 'Private Employees',
        'Pengrajin & Pelaku UMKM': 'Artisans & MSMEs',
        'Guru / Tenaga Pendidik': 'Teachers / Educators',
        'PNS': 'Civil Servants',
        'TNI & POLRI': 'Military & Police',
        'Buruh Harian & Wiraswasta Lainnya': 'Laborers & Self-Employed',
        'Belum/Tidak Tamat SD': 'Below Primary School',
        'Tamat SD / Sederajat': 'Primary School',
        'Tamat SLTP / Sederajat': 'Junior High School',
        'Tamat SLTA / Sederajat': 'Senior High School',
        'Diploma / Sarjana (D1-S2)': 'Diploma / Bachelor+',
        'Padi (Luas Panen 112 Ha)': 'Rice Paddy (112 Ha)',
        'Buah-buahan (Kelapa & Mangga)': 'Fruits (Coconut & Mango)',
        'Sayuran Pesisir': 'Coastal Vegetables',
        'Ketela / Umbi-umbian': 'Cassava / Tubers',
        'Jagung': 'Corn',
        'Jalan Beton / Cor': 'Concrete Road',
        'Jalan Aspal': 'Asphalt Road',
        'Jalan Sirtu / Makadam': 'Gravel / Macadam Road',
        'Jalan Tanah': 'Dirt Road',
        'Islam': 'Islam',
        'Protestan': 'Protestant',
        'Katolik': 'Catholic',
        'Buddha': 'Buddhist',
        'Hindu': 'Hindu',
    };

    let cachedData = null;
    const instances = [];

    const renderAllCharts = () => {
        if (!cachedData) return;
        const isEn = localStorage.getItem('eq_lang') === 'en';
        const tr = (txt) => (isEn ? (enLabelMap[txt] || txt) : txt);

        while (instances.length > 0) {
            instances.pop()?.destroy();
        }

        const palette = ['#059669', '#0284c7', '#d97706', '#7c3aed', '#e11d48', '#0d9488', '#4f46e5', '#64748b'];

        const makeChart = (id, type, items, labelKey, valKey, dsId, dsEn, customColor = null, extraOptions = {}) => {
            const ctx = document.getElementById(id);
            if (!ctx || !items || !items.length) return;
            instances.push(new Chart(ctx, {
                type,
                data: {
                    labels: items.map(i => tr(i[labelKey])),
                    datasets: [{
                        label: isEn ? dsEn : dsId,
                        data: items.map(i => Number(i[valKey])),
                        backgroundColor: customColor ?? (type === 'bar' ? '#059669' : palette),
                        borderRadius: type === 'bar' ? 6 : 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: type === 'bar' ? 'top' : 'bottom' } },
                    ...extraOptions
                }
            }));
        };

        if (cachedData.ticket_stats && document.getElementById('chartTicketStats')) {
            const ts = cachedData.ticket_stats;
            makeChart(
                'chartTicketStats', 'doughnut',
                [
                    { label: isEn ? 'New / Pending' : 'Baru / Menunggu', val: Number(ts.baru || 0) },
                    { label: isEn ? 'In Progress' : 'Sedang Diproses', val: Number(ts.diproses || 0) },
                    { label: isEn ? 'Completed' : 'Selesai Ditangani', val: Number(ts.selesai || 0) },
                ],
                'label', 'val', 'Jumlah Tiket', 'Total Tickets', ['#f59e0b', '#0284c7', '#059669']
            );
        }

        makeChart(
            'chartKemendesIndex', 'bar', cachedData.kemendes_dimensions, 'label', 'value_number',
            'Capaian Indeks (%)', 'Index Score (%)', ['#059669', '#10b981', '#0284c7', '#0d9488', '#d97706', '#e11d48'],
            { indexAxis: 'y', scales: { x: { min: 0, max: 100 } } }
        );

        const problemSocial = (cachedData.problem_stats || []).filter(p => Number(p.value_number) >= 50);
        makeChart(
            'chartVillageProblems', 'bar', problemSocial, 'label', 'value_number',
            'Jumlah Terdampak (KK / Rumah / Orang)', 'Affected (HH / Houses / People)', '#e11d48', { indexAxis: 'y' }
        );

        makeChart('chartLandUse', 'doughnut', cachedData.land_uses, 'category_name', 'area_hectares', 'Luas (Ha)', 'Area (Ha)');
        makeChart('chartLivelihoods', 'bar', cachedData.livelihoods, 'label', 'value_number', 'Jumlah Penduduk', 'Population');
        makeChart('chartEducations', 'bar', cachedData.educations, 'label', 'value_number', 'Jumlah Penduduk', 'Population');
        makeChart('chartReligions', 'pie', cachedData.religions, 'label', 'value_number', 'Jiwa', 'People');
        makeChart('chartAgriculture', 'bar', cachedData.agriculture, 'label', 'value_number', 'Produksi (Ton/Tahun)', 'Production (Tons/Yr)');
        makeChart('chartInfrastructure', 'doughnut', cachedData.infrastructure, 'label', 'value_number', 'Panjang (Km)', 'Length (Km)');
    };

    try {
        const res = await fetch('/api/charts');
        cachedData = await res.json();
        activeWraps.forEach(w => w.classList.remove('skeleton-shimmer'));
        renderAllCharts();
        window.addEventListener('eq:langchange', renderAllCharts);
    } catch (err) {
        activeWraps.forEach(w => w.classList.remove('skeleton-shimmer'));
        console.error('Gagal memuat grafik:', err);
    }
});