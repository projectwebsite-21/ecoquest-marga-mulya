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

    // Aktifkan skeleton shimmer saat data grafik sedang dimuat
    activeWraps.forEach(w => w.classList.add('skeleton-shimmer'));

    try {
        const res = await fetch('/api/charts');
        const data = await res.json();
        const palette = ['#059669', '#0284c7', '#d97706', '#7c3aed', '#e11d48', '#0d9488', '#4f46e5', '#64748b'];

        activeWraps.forEach(w => w.classList.remove('skeleton-shimmer'));

        const makeChart = (id, type, items, labelKey, valKey, datasetLabel, customColor = null, extraOptions = {}) => {
            const ctx = document.getElementById(id);
            if (!ctx || !items || !items.length) return;
            new Chart(ctx, {
                type,
                data: {
                    labels: items.map(i => i[labelKey]),
                    datasets: [{
                        label: datasetLabel,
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
            });
        };

        if (data.ticket_stats && document.getElementById('chartTicketStats')) {
            const ts = data.ticket_stats;
            makeChart(
                'chartTicketStats', 'doughnut',
                [
                    { label: 'Baru / Menunggu', val: Number(ts.baru || 0) },
                    { label: 'Sedang Diproses', val: Number(ts.diproses || 0) },
                    { label: 'Selesai Ditangani', val: Number(ts.selesai || 0) },
                ],
                'label', 'val', 'Jumlah Tiket', ['#f59e0b', '#0284c7', '#059669']
            );
        }

        makeChart(
            'chartKemendesIndex', 'bar', data.kemendes_dimensions, 'label', 'value_number',
            'Capaian Indeks (%)', ['#059669', '#10b981', '#0284c7', '#0d9488', '#d97706', '#e11d48'],
            { indexAxis: 'y', scales: { x: { min: 0, max: 100 } } }
        );

        const problemSocial = (data.problem_stats || []).filter(p => Number(p.value_number) >= 50);
        makeChart(
            'chartVillageProblems', 'bar', problemSocial, 'label', 'value_number',
            'Jumlah Terdampak (KK / Rumah / Orang)', '#e11d48', { indexAxis: 'y' }
        );

        makeChart('chartLandUse', 'doughnut', data.land_uses, 'category_name', 'area_hectares', 'Luas (Ha)');
        makeChart('chartLivelihoods', 'bar', data.livelihoods, 'label', 'value_number', 'Jumlah Penduduk');
        makeChart('chartEducations', 'bar', data.educations, 'label', 'value_number', 'Jumlah Penduduk');
        makeChart('chartReligions', 'pie', data.religions, 'label', 'value_number', 'Jiwa');
        makeChart('chartAgriculture', 'bar', data.agriculture, 'label', 'value_number', 'Produksi (Ton/Tahun)');
        makeChart('chartInfrastructure', 'doughnut', data.infrastructure, 'label', 'value_number', 'Panjang (Km)');
    } catch (err) {
        activeWraps.forEach(w => w.classList.remove('skeleton-shimmer'));
        console.error('Gagal memuat grafik:', err);
    }
});