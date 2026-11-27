document.addEventListener('DOMContentLoaded', async () => {
    const mapEl = document.getElementById('village-map');
    if (!mapEl || typeof L === 'undefined') return;

    const lat = parseFloat(mapEl.dataset.lat || '-6.0310');
    const lng = parseFloat(mapEl.dataset.lng || '106.5265');

    const map = L.map('village-map').setView([lat, lng], 14);

    // 1. Base Map Satelit (Esri World Imagery) & OpenStreetMap
    const satelit = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        { attribution: 'Tiles &copy; Esri World Imagery', maxZoom: 19 }
    );
    const osm = L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        { attribution: '&copy; OpenStreetMap contributors', maxZoom: 19 }
    );
    satelit.addTo(map);

    const overlayMaps = {};

    const createPinIcon = (bg, symbol) => L.divIcon({
        className: 'eco-pin-wrap',
        html: `<div class="eco-pin" style="background:${bg}">${symbol}</div>`,
        iconSize: [28, 28],
        iconAnchor: [14, 28],
        popupAnchor: [0, -26],
    });

    try {
        const [batasRes, jalanRes, apiRes] = await Promise.all([
            fetch('/assets/data/batas_desa.geojson'),
            fetch('/assets/data/jalan.geojson'),
            fetch('/api/charts'),
        ]);

        // 2. Layer Batas Wilayah Desa (Garis Merah-Putih Putus-putus seperti Google Maps)
        if (batasRes.ok) {
            const batasData = await batasRes.json();
            const haloLayer = L.geoJSON(batasData, {
                style: { color: '#ffffff', weight: 5, opacity: 0.75, fillOpacity: 0 }
            });
            const redDashLayer = L.geoJSON(batasData, {
                style: {
                    color: '#ef4444',
                    weight: 3,
                    dashArray: '6 5',
                    fillColor: '#ef4444',
                    fillOpacity: 0.10,
                },
                onEachFeature: (f, layer) => {
                    const p = f.properties || {};
                    layer.bindPopup(
                        `<strong>${p.nama_desa || 'Desa Marga Mulya'}</strong><br>
                         <small>${p.kecamatan || 'Kec. Mauk'}, ${p.kabupaten || 'Kab. Tangerang'}</small><br>
                         <small>Kode Wilayah: <b>${p.kode_wilayah || '36.03.08.2008'}</b></small><br>
                         <small>Luas: <b>${p.luas || '5,36 Km²'}</b></small>`
                    );
                },
            });

            const batasGroup = L.layerGroup([haloLayer, redDashLayer]).addTo(map);
            overlayMaps['Batas Desa Marga Mulya'] = batasGroup;

            // Zoom otomatis agar seluruh poligon desa terlihat pas di layar
            const bounds = redDashLayer.getBounds();
            if (bounds.isValid()) {
                map.fitBounds(bounds, { padding: [30, 30] });
            }
        }

        // 3. Layer Jaringan Jalan Desa
        if (jalanRes.ok) {
            const jalanData = await jalanRes.json();
            const jalanLayer = L.geoJSON(jalanData, {
                style: (f) => ({
                    color: f.properties?.kondisi === 'Baik' ? '#38bdf8' : '#f97316',
                    weight: 3,
                    opacity: 0.9,
                }),
                onEachFeature: (f, layer) => {
                    const p = f.properties || {};
                    layer.bindPopup(
                        `<strong>${p.nama_jalan || 'Jalan Desa'}</strong><br>
                         <small>${p.jenis_permukaan || '-'} (${p.panjang_km || 0} Km) • Kondisi: <b>${p.kondisi || '-'}</b></small>`
                    );
                },
            }).addTo(map);
            overlayMaps['Jaringan Jalan Desa'] = jalanLayer;
        }

        // 4. Titik Landmark Sekitar & Data Dinamis dari MySQL
        const markerGroup = L.layerGroup();

        // Landmark Referensi Batas Wilayah (seperti di screenshot)
        const landmarks = [
            { title: 'Tanjung Kait Beach', lat: -6.01778, lng: 106.52500, bg: '#0284c7', icon: '🏖️', detail: 'Pantai Tanjung Kait (Ujung Utara, Kec. Mauk)', dir: 'left' },
            { title: 'Ketapang', lat: -6.03650, lng: 106.51150, bg: '#059669', icon: '🌿', detail: 'Desa Ketapang (Perbatasan Barat Marga Mulya)', dir: 'left' },
            { title: 'Tugu Mauk (Kel. Mauk Timur)', lat: -6.05818, lng: 106.51217, bg: '#475569', icon: '📍', detail: 'Tugu Otto Iskandar Dinata — Kel. Mauk Timur (Luar Batas Selatan Desa)', dir: 'right' },
        ];
        landmarks.forEach((lm) => {
            L.marker([lm.lat, lm.lng], { icon: createPinIcon(lm.bg, lm.icon) })
                .bindTooltip(lm.title, { permanent: true, direction: lm.dir, className: 'map-label-tooltip', offset: [8, -14] })
                .bindPopup(`<strong>${lm.title}</strong><br><small>${lm.detail}</small>`)
                .addTo(markerGroup);
        });

        if (apiRes.ok) {
            const data = await apiRes.json();
            (data.markers || []).forEach((m) => {
                const isWisata = m.group === 'WISATA';
                const isUmkm = m.group === 'UMKM';
                const bg = isWisata ? '#9333ea' : (isUmkm ? '#d97706' : '#059669');
                const icon = isWisata ? '📷' : (isUmkm ? '🛍️' : '🏛️');

                const marker = L.marker([m.lat, m.lng], { icon: createPinIcon(bg, icon) })
                    .bindPopup(`<strong>${m.title}</strong><br><span style="color:#059669;font-size:12px;">${m.group}</span><br><small>${m.detail || ''}</small>`);

                // Tampilkan label permanen di pin utama agar peta tetap rapi
                if (isWisata || m.title.includes('Kantor Pemerintah')) {
                    const shortLabel = m.title.includes('Kantor Pemerintah') ? 'Kantor Desa Marga Mulya' : m.title;
                    marker.bindTooltip(shortLabel, { permanent: true, direction: 'left', className: 'map-label-tooltip', offset: [-8, -14] });
                }
                marker.addTo(markerGroup);
            });
        }

        markerGroup.addTo(map);
        overlayMaps['Pin Wisata, UMKM & Fasilitas'] = markerGroup;

        // 5. Kontrol Layer di Pojok Kanan Atas
        L.control.layers(
            { 'Satelit': satelit, 'Peta Jalan (OSM)': osm },
            overlayMaps,
            { collapsed: true }
        ).addTo(map);

        // 6. Legenda Ringkas
        const legend = L.control({ position: 'bottomright' });
        legend.onAdd = () => {
            const div = L.DomUtil.create('div', 'leaflet-legend bg-white/95 p-2.5 rounded-xl shadow text-[11px] leading-snug border border-slate-200');
            div.innerHTML = `
                <div style="font-weight:700;margin-bottom:4px;">Desa Marga Mulya</div>
                <div><span style="display:inline-block;width:14px;border-top:3px dashed #ef4444;margin-right:5px;vertical-align:middle;"></span>Batas Desa (5,36 Km²)</div>
                <div><span style="display:inline-block;width:12px;height:3px;background:#38bdf8;margin-right:5px;vertical-align:middle;"></span>Jalan Baik &nbsp;<span style="display:inline-block;width:12px;height:3px;background:#f97316;margin-right:4px;vertical-align:middle;"></span>Perlu Perbaikan</div>
            `;
            return div;
        };
        legend.addTo(map);
    } catch (err) {
        console.error('Gagal memuat peta satelit:', err);
    }
});