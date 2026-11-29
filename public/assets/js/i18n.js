document.addEventListener('DOMContentLoaded', () => {
    const langBtn = document.getElementById('btn-toggle-lang');
    if (!langBtn) return;

    const exactDict = {
        // Top Bar & Navbar
        'Beranda': 'Home',
        'Profil Desa': 'Village Profile',
        'Informasi Desa': 'Village Info',
        'Wisata & UMKM': 'Tourism & MSME',
        'Kegiatan': 'Activities',
        'Galeri': 'Gallery',
        'Kontak': 'Contact',
        'Login Admin': 'Admin Login',
        'Kontras': 'Contrast',
        'Mode Terang': 'Light Mode',
        'Portal Digital EcoQuest': 'EcoQuest Digital Portal',
        'Kecamatan Mauk': 'Mauk District',
        'Kabupaten Tangerang': 'Tangerang Regency',
        'Senin - Jumat, 08.00 - 15.30 WIB': 'Mon - Fri, 08:00 - 15:30 WIB',
        'Kecamatan Mauk, Kabupaten Tangerang, Banten': 'Mauk District, Tangerang Regency, Banten',
        'Portal Resmi Kecamatan Mauk • Kabupaten Tangerang': 'Official Portal of Mauk District • Tangerang Regency',

        // Kategori huruf kecil dari database (ditampilkan uppercase oleh CSS)
        'kegiatan': 'activity',
        'kegiatan rutin': 'routine activity',
        'organisasi': 'organization',
        'berita': 'news',
        'umkm': 'msme',
        'lingkungan': 'environment',
        'wisata': 'tourism',
        'infrastruktur': 'infrastructure',
        'budaya': 'culture',
        'pemerintahan': 'governance',
        'keamanan': 'security',
        'ibadah': 'worship',
        'pendidikan': 'education',
        'kesehatan': 'health',
        'ekonomi': 'economy',
        'baru': 'new',
        'diproses': 'in progress',
        'selesai': 'completed',

        // Hero & Beranda
        'Selamat Datang di Website Resmi': 'Welcome to the Official Website of',
        'Pesisir Asri, Ekonomi Mandiri, Informasi Transparan': 'Scenic Coast, Independent Economy, Transparent Information',
        'Portal resmi informasi pemerintahan, statistik warga, potensi ekowisata pesisir, dan etalase UMKM lokal Desa Marga Mulya.': 'Official portal for governance info, resident statistics, coastal ecotourism, and local MSMEs of Desa Marga Mulya.',
        'Jelajahi Wisata & UMKM': 'Explore Tourism & MSME',
        'Data Statistik Desa': 'Village Statistics',
        'Total Penduduk (Jiwa)': 'Total Population',
        'Kepala Keluarga (KK)': 'Households (KK)',
        'Wisata, Budaya & UMKM': 'Tourism, Culture & MSME',
        'Waktu Lokal Desa': 'Local Village Time',
        'Prakiraan Real-Time': 'Real-Time Forecast',
        'Kelembapan': 'Humidity',
        'Kecepatan Angin': 'Wind Speed',
        'Perbarui': 'Refresh',
        'Sumber: Open-Meteo API': 'Source: Open-Meteo API',
        'Metode Kemenag RI': 'Kemenag RI Method',
        'Jadwal Sholat Wilayah Desa Marga Mulya': 'Prayer Schedule for Desa Marga Mulya',
        'Sumber: AlAdhan API (Metode Kemenag RI)': 'Source: AlAdhan API (Kemenag RI Method)',
        'Gagal memuat jadwal sholat real-time dari server.': 'Unable to load real-time prayer times from server.',
        'Data cuaca sedang tidak dapat dimuat': 'Weather data could not be loaded',
        'Coba Lagi': 'Try Again',
        'Sorotan Visual Desa': 'Village Visual Highlights',
        'Papan Info Terbaru Desa Marga Mulya': 'Latest Info Board of Desa Marga Mulya',
        'Lihat Semua Galeri →': 'View All Gallery →',
        'Layanan Pengaduan & Transparansi Publik': 'Public Complaint & Transparency Service',
        'Punya Aspirasi, Pertanyaan, atau Keluhan Infrastruktur?': 'Have Aspirations, Questions, or Infrastructure Reports?',
        'Sampaikan langsung kepada Pemerintah Desa Marga Mulya melalui layanan pengaduan online atau ajukan pembaruan data lapangan, lalu pantau progresnya dengan kode tiket.': 'Submit directly to the Desa Marga Mulya Government via our online complaint service or propose field data updates, and track progress with your ticket code.',
        'Kirim Aspirasi Sekarang →': 'Submit Aspiration Now →',
        'Statistik Laporan Tiket Aspirasi': 'Aspiration Ticket Statistics',
        'Total Masuk': 'Total Tickets',
        'Baru / Antre': 'New / Pending',
        'Diproses': 'In Progress',
        'Selesai': 'Completed',
        'Per Kategori:': 'By Category:',
        'Lacak Status Tiket Aspirasi': 'Track Aspiration Ticket Status',
        'Contoh kode tiket:': 'Example ticket code:',
        'Lacak Tiket': 'Track Ticket',
        'Lacak': 'Track',
        'Grafik Distribusi Status Tiket': 'Ticket Status Distribution Chart',
        'Tanggapan Admin Desa:': 'Village Admin Reply:',
        'Usulan Data:': 'Data Proposal:',
        'Wisata, Budaya & UMKM Lokal': 'Local Tourism, Culture & MSMEs',
        'Pilih kategori untuk membedakan destinasi wisata, seni budaya, dan produk UMKM warga.': 'Select a category to filter tourism spots, cultural heritage, and local MSME products.',
        'Lihat Direktori Lengkap →': 'View Full Directory →',
        'Semua': 'All',
        'Wisata Desa': 'Village Tourism',
        'UMKM Lokal': 'Local MSME',
        'Budaya & Seni': 'Culture & Arts',
        'Pesan WA': 'Order via WA',
        'Hubungi WA': 'Contact WA',
        'Tanya via WA': 'Ask via WA',
        'Selengkapnya →': 'Read More →',
        'Agenda & Kegiatan Rutin Desa': 'Village Routine Agendas & Activities',
        'Jadwal Posyandu, gerakan mangrove pesisir, PKK, dan kelompok tani.': 'Posyandu schedules, coastal mangrove action, PKK, and farmer groups.',
        'Semua Kegiatan →': 'All Activities →',

        // Profil Desa
        'Profil Desa Marga Mulya': 'Profile of Desa Marga Mulya',
        'Visi Desa': 'Village Vision',
        'Misi Desa': 'Village Mission',
        'Terwujudnya Desa Marga Mulya yang maju, mandiri, religius, sejahtera, dan berkelanjutan berbasis potensi pesisir dan ekonomi kerakyatan.': 'Realizing an advanced, independent, religious, prosperous, and sustainable Desa Marga Mulya based on coastal potential and community economy.',
        '1. Meningkatkan kualitas pelayanan publik desa berbasis digital dan transparan.': '1. Improving digital and transparent village public services.',
        '2. Mengembangkan potensi ekowisata pesisir dan UMKM lokal.': '2. Developing coastal ecotourism potential and local MSMEs.',
        '3. Memperkuat ketahanan lingkungan pesisir serta kualitas kesehatan dan pendidikan warga.': '3. Strengthening coastal environmental resilience as well as resident health and education quality.',
        'A. Kondisi Geografis & Penggunaan Lahan': 'A. Geographical Conditions & Land Use',
        'Luas Wilayah:': 'Total Area:',
        'Batas Utara:': 'North Border:',
        'Batas Timur:': 'East Border:',
        'Batas Selatan:': 'South Border:',
        'Batas Barat:': 'West Border:',
        'Laut Jawa (Pesisir Utara Tangerang)': 'Java Sea (North Coast of Tangerang)',
        'Desa Tanjung Anom': 'Tanjung Anom Village',
        'Desa Banyu Asih': 'Banyu Asih Village',
        'Desa Mauk Barat': 'West Mauk Village',
        'Penggunaan Lahan': 'Land Use',
        'Luas (Ha)': 'Area (Ha)',
        'Persawahan': 'Rice Fields',
        'Perkebunan & Tambak Pesisir': 'Plantations & Coastal Ponds',
        'Pemukiman Warga': 'Residential Area',
        'Pekarangan': 'Home Yards',
        'Prasarana Umum Lainnya': 'Other Public Facilities',
        'Taman & Ruang Terbuka': 'Parks & Open Space',
        'Perkuburan': 'Cemetery',
        'Perkantoran Pemerintahan': 'Government Offices',
        'Peta Satelit, Batas Wilayah & Fasilitas Desa': 'Satellite Map, Village Boundaries & Facilities',
        'B. Pemerintahan Desa & Kecamatan': 'B. Village & Sub-District Government',
        'Kepala Desa': 'Village Head',
        'Sekretaris Desa': 'Village Secretary',
        'Kaur Keuangan': 'Head of Finance',
        'Kaur Umum & Perencanaan': 'Head of General & Planning',
        'Kasi Pemerintahan': 'Head of Governance Section',
        'Kasi Kesejahteraan & Pelayanan': 'Head of Welfare & Service',
        'Camat Pembina Wilayah (Kecamatan)': 'Sub-District Head (District)',
        'Kasi Pemberdayaan Masyarakat (Kecamatan)': 'Community Empowerment Officer (District)',
        'Aktif': 'Active',
        'PNS Aktif': 'Active Civil Servant',
        'J. Budaya & Kesenian Lokal': 'J. Local Culture & Traditional Arts',

        // Informasi Desa & Kemendes PDTT
        'Informasi, Output Kemendes PDTT & Statistik Desa': 'Village Information, Kemendes PDTT Output & Statistics',
        'Pemetaan kemandirian desa berdasarkan': 'Village independence mapping based on',
        '6 Dimensi Indeks Desa (Kemendes PDTT)': '6 Dimensions of Village Index (Kemendes PDTT)',
        ', indikator masalah prioritas, serta data sektoral A–I yang dikelola dinamis via CMS.': ', priority problem indicators, and sectoral data A–I managed dynamically via CMS.',
        'Cetak / Simpan PDF': 'Print / Save PDF',
        'Standar Output Kemendes PDTT (Permendesa No. 9/2024)': 'Kemendes PDTT Output Standard (Permendesa No. 9/2024)',
        'Status Indeks Desa: MAJU (Menuju Mandiri)': 'Village Index Status: ADVANCED (Toward Independent)',
        'Dimensi unggul berada pada': 'Superior dimensions are in',
        'Tata Kelola Pemerintahan (84,5%)': 'Village Governance (84.5%)',
        'dan': 'and',
        'Sosial (81,2%)': 'Social (81.2%)',
        ', sementara fokus penguatan diarahkan pada': ', while strengthening efforts focus on',
        'Lingkungan Pesisir & Ekonomi UMKM': 'Coastal Environment & MSME Economy',
        'Skor Indeks Desa': 'Village Index Score',
        'Skala 0 – 100 Poin': 'Scale 0 – 100 Points',
        'Capaian 6 Dimensi Indeks Desa (Kemendes PDTT)': '6 Dimensions of Village Index Achievement (Kemendes PDTT)',
        'Mengukur kekuatan layanan dasar, sosial, ekonomi, lingkungan, aksesibilitas & tata kelola.': 'Measuring basic services, social, economy, environment, accessibility & governance.',
        'Statistik Masalah Prioritas Warga (SDGs Desa)': 'Priority Community Problem Statistics (Village SDGs)',
        'Data kesenjangan sosial & sanitasi sebagai acuan prioritas Dana Desa dan mitra CSR.': 'Social & sanitation gap data as a reference for Village Fund and CSR priorities.',
        'Rincian Indikator Masalah & Kebutuhan Penanganan Desa': 'Detailed Problem Indicators & Village Action Needs',
        'Jalan Desa Rusak Ringan & Berat': 'Lightly & Severely Damaged Village Roads',
        'Lahan Pesisir / Tambak Rawan Abrasi': 'Coastal Land / Ponds Prone to Abrasion',
        'Rumah Tangga Belum Akses Air Bersih Perpipaan': 'Households Without Piped Clean Water',
        'Rumah Belum Memiliki Jamban Sehat (Septic Tank)': 'Houses Without Healthy Sanitation (Septic Tank)',
        'Pencari Kerja Usia Produktif Belum Terserap': 'Productive-Age Unemployed Job Seekers',
        'Hunian Non-Permanen / Prioritas Bedah Rumah': 'Non-Permanent Housing / Renovation Priority',
        'Mata Pencaharian Pokok Penduduk': 'Primary Livelihoods of Residents',
        'Tingkat Pendidikan Penduduk': 'Resident Education Levels',
        'Produksi Pertanian (Ton/Tahun)': 'Agricultural Production (Tons/Year)',
        'Jenis Permukaan Jalan & Demografi Agama': 'Road Surface Types & Religious Demographics',
        'Direktori Fasilitas Publik Desa': 'Village Public Facilities Directory',
        'Kategori': 'Category',
        'Jenis': 'Type',
        'Nama Fasilitas': 'Facility Name',
        'Jumlah': 'Quantity',
        'Keterangan': 'Notes',
        'C. Kependudukan & Angkatan Kerja': 'C. Population & Workforce',
        'D. Agama & Fasilitas Ibadah': 'D. Religion & Worship Facilities',
        'E. Pendidikan Formal & Non-Formal': 'E. Formal & Non-Formal Education',
        'F. Kesehatan, Gizi & Sanitasi': 'F. Health, Nutrition & Sanitation',
        'G. Pertanian & Pengairan': 'G. Agriculture & Irrigation',
        'G. Populasi Peternakan': 'G. Livestock Population',
        'H. Ekonomi, Industri & Pajak': 'H. Economy, Industry & Tax',
        'I. Infrastruktur Jalan Desa': 'I. Village Road Infrastructure',
        'B. Keamanan & Administrasi Wilayah': 'B. Security & Regional Administration',
        'Demografi Dasar': 'Basic Demographics',
        'Tenaga Kerja': 'Workforce',
        'Mata Pencaharian': 'Livelihoods',
        'Perkawinan': 'Marriages & Divorces',
        'Pemeluk Agama': 'Religious Adherents',
        'Tenaga Kesehatan': 'Health Workers',
        'Gizi & Imunisasi': 'Nutrition & Immunization',
        'Sanitasi & Air Bersih': 'Sanitation & Clean Water',
        'Program KB': 'Family Planning Program',
        'Pengairan Sawah': 'Rice Field Irrigation',
        'Produksi Tanaman': 'Crop Production',
        'Kelembagaan': 'Institutions',
        'Ternak Besar': 'Large Livestock',
        'Unggas': 'Poultry',
        'Industri & Kerajinan': 'Industry & Crafts',
        'Keuangan & Perdagangan': 'Finance & Trade',
        'Pajak & Energi': 'Tax & Energy',
        'Status Jalan': 'Road Status',
        'Jenis Permukaan': 'Surface Type',
        'Aparat & Keamanan': 'Officials & Security',
        'Non-Formal & Paket': 'Non-Formal & Equivalency',
        'Jumlah Penduduk Laki-laki': 'Male Population',
        'Jumlah Penduduk Perempuan': 'Female Population',
        'Jumlah Kepala Keluarga (KK)': 'Total Households (KK)',
        'Tenaga Kerja Usia 18-56 Tahun': 'Workforce (Ages 18–56)',
        'Pencari Kerja Terdaftar': 'Registered Job Seekers',
        'Nelayan & Pembudidaya Tambak': 'Fishermen & Aquaculture Farmers',
        'Petani': 'Farmers',
        'Karyawan Swasta': 'Private Sector Employees',
        'Pengrajin & Pelaku UMKM': 'Artisans & MSME Actors',
        'Guru / Tenaga Pendidik': 'Teachers / Educators',
        'TNI & POLRI': 'Military & Police',
        'Buruh Harian & Wiraswasta Lainnya': 'Daily Laborers & Other Self-Employed',
        'Belum/Tidak Tamat SD': 'Did Not Complete Primary School',
        'Tamat SD / Sederajat': 'Primary School Graduate',
        'Tamat SLTP / Sederajat': 'Junior High Graduate',
        'Tamat SLTA / Sederajat': 'Senior High Graduate',
        'Diploma / Sarjana (D1-S2)': 'Diploma / Bachelor Degree',
        'Jumlah Pernikahan (Tahun Berjalan)': 'Marriages (Current Year)',
        'Jumlah Perceraian (Tahun Berjalan)': 'Divorces (Current Year)',
        'Aparat Pemerintah Desa': 'Village Government Officials',
        'Anggota Linmas Desa': 'Community Protection (Linmas)',
        'Rukun Warga (RW)': 'Community Units (RW)',
        'Rukun Tetangga (RT)': 'Neighborhood Units (RT)',
        'Dokter Umum': 'General Practitioners',
        'Bidan Desa': 'Village Midwives',
        'Perawat': 'Nurses',
        'Dukun Bayi Terlatih (Mitra Bidan)': 'Trained Birth Attendants',
        'Cakupan Imunisasi Dasar Lengkap Bayi': 'Complete Infant Immunization Coverage',
        'Balita dengan Status Gizi Baik': 'Toddlers with Good Nutrition',
        'Rumah Tangga Akses Air Bersih Layak': 'Households with Clean Water Access',
        'Rumah Layak Huni (Permanen/Semi)': 'Livable Houses (Permanent/Semi)',
        'Rumah dengan Jamban Sehat (Septic Tank)': 'Houses with Septic Tank Sanitation',
        'Pengguna Bahan Bakar Gas LPG': 'LPG Cooking Gas Users',
        'Pasangan Usia Subur (PUS)': 'Couples of Childbearing Age',
        'Peserta KB Aktif': 'Active Family Planning Participants',
        'Sawah Irigasi Teknis & Setengah Teknis': 'Irrigated Rice Fields',
        'Sawah Tadah Hujan': 'Rainfed Rice Fields',
        'Padi (Luas Panen 112 Ha)': 'Rice Paddy (112 Ha Harvested)',
        'Buah-buahan (Kelapa & Mangga)': 'Fruits (Coconut & Mango)',
        'Sayuran Pesisir': 'Coastal Vegetables',
        'Ketela / Umbi-umbian': 'Cassava / Tubers',
        'Jagung': 'Corn',
        'Jumlah Kelompok Tani & Nelayan': 'Farmer & Fisherman Groups',
        'Kambing & Domba': 'Goats & Sheep',
        'Sapi': 'Cattle',
        'Kerbau': 'Buffalo',
        'Ayam Kampung & Ras': 'Chickens',
        'Itik / Bebek Tambak': 'Ducks',
        'Burung Puyuh': 'Quails',
        'Industri Menengah (Olahan Laut/Kayu/Konveksi)': 'Medium Industries (Seafood/Wood/Apparel)',
        'Industri Kecil / Kerajinan Rumah Tangga': 'Small Industries / Home Crafts',
        'Agen Bank / Lembaga Keuangan Mikro': 'Bank Agents / Microfinance',
        'Toko / Minimarket & Sarana Perdagangan': 'Shops / Markets & Trade Facilities',
        'Realisasi Penerimaan PBB Desa': 'Village Land Tax Realization',
        'Rumah Tangga Terpasang Listrik PLN': 'Households with PLN Electricity',
        'Jalan Desa': 'Village Roads',
        'Jalan Antar Desa': 'Inter-Village Roads',
        'Jalan Kabupaten': 'Regency Roads',
        'Jalan Beton / Cor': 'Concrete Roads',
        'Jalan Aspal': 'Asphalt Roads',
        'Jalan Sirtu / Makadam': 'Gravel / Macadam Roads',
        'Jalan Tanah': 'Dirt Roads',

        // Tabel Fasilitas Publik
        'Kantor Pemerintahan': 'Government Office',
        'Kantor Pemerintah Desa Marga Mulya': 'Desa Marga Mulya Government Office',
        'Balai Desa': 'Village Hall',
        'Balai Serbaguna Marga Mulya': 'Marga Mulya Multipurpose Hall',
        'Pos Polisi': 'Police Post',
        'Pos Polsubsektor Pesisir Mauk': 'Mauk Coastal Sub-Sector Police Post',
        'Pos Kamling': 'Neighborhood Watch Post',
        'Pos Ronda / Kamling Tersebar (25 RT)': 'Community Security Posts (25 RTs)',
        'Masjid': 'Mosque',
        'Masjid Jami Al-Muttaqin & Masjid Desa': 'Al-Muttaqin Grand Mosque & Village Mosques',
        'Mushola': 'Prayer Room',
        'Mushola Tingkat RT/RW': 'Neighborhood Prayer Rooms (RT/RW)',
        'Gereja / Rumah Ibadah Lain': 'Church / Other Worship House',
        'Rumah Doa Masyarakat Sekitar': 'Local Community Prayer House',
        'SDN Marga Mulya I, II, III & MI Swasta': 'Public Elementary Schools I-III & Private MI',
        'SMPN & MTs Swasta Marga Mulya': 'Public Junior High & Private MTs Marga Mulya',
        'SMK Kelautan & Perikanan Marga Mulya': 'Marga Mulya Maritime & Fisheries Vocational School',
        'Puskesmas Pembantu': 'Auxiliary Health Center',
        'Pustu Desa Marga Mulya': 'Desa Marga Mulya Auxiliary Health Center',
        'Posyandu Melati 1 s.d. 6': 'Posyandu Melati Posts 1 to 6',
        'Praktik Dokter / Bidan': 'Doctor / Midwife Practice',
        'Praktik Bidan Desa & Klinik Pratama': 'Village Midwife & Primary Clinic',
        'Apotek': 'Pharmacy',
        'Apotek Rakyat & Toko Obat Desa': 'Community Pharmacy & Village Drugstore',
        'Pasar Tradisional': 'Traditional Market',
        'Pasar Pagi Marga Mulya': 'Marga Mulya Morning Market',
        'Pasar Tanpa Bangunan': 'Open-Air Market',
        'Tempat Pelelangan Ikan (TPI) Pesisir': 'Coastal Fish Auction Market (TPI)',
        'Koperasi / KUD': 'Cooperative / KUD',
        'Koperasi Nelayan & KUD Mulya Sejahtera': 'Fishermen Cooperative & Mulya Sejahtera KUD',
        '32 Ruang Kelas': '32 Classrooms',
        '16 Ruang Kelas': '16 Classrooms',
        '12 Ruang Kelas': '12 Classrooms',
        'Baik': 'Good',
        'Aktif Bulanan': 'Active Monthly',
        'Aktif Pagi': 'Active Morning',
        'Aktif Swadaya': 'Community Active',

        // Potensi Wisata, Budaya, UMKM (Judul, Deskripsi, Lokasi)
        'Wisata Pesisir, Budaya & Etalase UMKM': 'Coastal Tourism, Culture & MSME Showcase',
        'Pilih tab di bawah untuk memfilter kategori Wisata, UMKM, atau Budaya Desa Marga Mulya.': 'Select a tab below to filter Tourism, MSMEs, or Culture of Desa Marga Mulya.',
        'Cari': 'Search',
        '1. Wisata Desa Marga Mulya (Data K)': '1. Village Tourism of Marga Mulya (Data K)',
        'Destinasi pantai, ekowisata mangrove, dan wisata keluarga di kawasan pesisir.': 'Beach destinations, mangrove ecotourism, and family attractions along the coast.',
        '2. UMKM & Produk Lokal Warga (Data M)': '2. Local MSMEs & Products (Data M)',
        'Produk olahan laut dan kerajinan daur ulang PKK yang dapat dipesan langsung ke pelaku usaha.': 'Seafood products and PKK recycled crafts available directly from local makers.',
        '3. Budaya & Kesenian Tradisional (Data J)': '3. Traditional Culture & Arts (Data J)',
        'Warisan tradisi pesisir dan kelompok seni masyarakat yang tetap lestari.': 'Preserved coastal heritage traditions and community performing arts.',
        'Peta Lokasi Wisata, Budaya & Sentra UMKM': 'Map of Tourism, Culture & MSME Centers',
        'Pantai Pasir Putih Madhato': 'Madhato White Sand Beach',
        'Destinasi wisata pantai pesisir unggulan Desa Marga Mulya yang menawarkan panorama matahari terbenam, area bersantai keluarga, serta kuliner hasil laut segar dari nelayan setempat.': 'A premier coastal beach destination in Desa Marga Mulya offering sunset views, family relaxation areas, and fresh seafood from local fishermen.',
        'Pesisir Utara Desa Marga Mulya, Mauk': 'North Coast of Desa Marga Mulya, Mauk',
        'Ekowisata Hutan Mangrove Marga Mulya': 'Marga Mulya Mangrove Forest Ecotourism',
        'Kawasan konservasi mangrove sekaligus edukasi lingkungan pesisir untuk menahan abrasi pantai, dilengkapi jalur tracking kayu dan spot penanaman bibit bakau bersama komunitas.': 'A mangrove conservation and coastal environmental education area to prevent beach abrasion, featuring wooden boardwalks and community planting spots.',
        'Blok Pesisir Timur, Desa Marga Mulya': 'East Coast Block, Desa Marga Mulya',
        'Wisata Pemancingan & Kuliner Tambak': 'Pond Fishing & Culinary Tourism',
        'Area pemancingan keluarga berbasis tambak bandeng dan udang warga dengan saung makan tradisional di tepi tambak.': 'A family fishing area set around local milkfish and shrimp ponds with traditional waterside dining huts.',
        'Kampung Bebulak, Desa Marga Mulya': 'Kampung Bebulak, Desa Marga Mulya',
        'Wisata Pedesaan Kampung Bebulak': 'Kampung Bebulak Rural Tourism',
        'Kawasan pedesaan asri dan tenang di Desa Marga Mulya yang dikelilingi hamparan sawah, kebun kelapa, dan jalan setapak bernuansa klasik—terkenal juga dalam sejarah lokal sebagai lokasi syuting film laga klasik Indonesia (era Si Jampang).': 'A serene rural area in Desa Marga Mulya surrounded by rice paddies, coconut groves, and classic village lanes—also renowned locally as a filming set for classic Indonesian action movies.',
        'Kawasan pedesaan asri dan tenang di Desa Marga Mulya yang dikelilingi hamparan sawah, kebun kelapa, dan jalan setapak bernuansa klasik—terkenal juga dalam sejarah lokal sebagai lokasi syuting film laga klasik Indonesia.': 'A serene rural area in Desa Marga Mulya surrounded by rice paddies, coconut groves, and classic village lanes—also renowned locally as a filming set for classic Indonesian action movies.',
        'Tradisi Sedekah Laut Nelayan': 'Fishermen Sea Thanksgiving Tradition (Sedekah Laut)',
        'Upacara syukuran tahunan masyarakat pesisir Desa Marga Mulya sebagai wujud rasa syukur atas hasil tangkapan laut dan doa keselamatan bersama.': 'An annual coastal thanksgiving ceremony in Desa Marga Mulya expressing gratitude for ocean harvests and praying for safety.',
        'Pelabuhan Nelayan Marga Mulya': 'Marga Mulya Fishermen Harbor',
        'Seni Rebana & Marawis Remaja Desa': 'Village Youth Rebana & Marawis Ensemble',
        'Kelompok seni musik tradisional Islami yang aktif tampil pada hari besar keagamaan, hajatan warga, dan penyambutan tamu desa.': 'A traditional Islamic percussion group actively performing at religious holidays, community celebrations, and guest welcomes.',
        'Balai Desa Marga Mulya': 'Desa Marga Mulya Village Hall',
        'Sanggar Pencak Silat Tradisional': 'Traditional Pencak Silat Studio',
        'Pelatihan bela diri tradisional bagi generasi muda desa guna melestarikan warisan budaya lokal dan kedisiplinan remaja.': 'Traditional martial arts training for village youth to preserve local cultural heritage and discipline.',
        'Tas & Kerajinan Daur Ulang PKK': 'PKK Recycled Bags & Handicrafts',
        'Produk tas belanja, dompet, dan tempat tisu ramah lingkungan hasil kreasi ibu-ibu PKK Desa Marga Mulya berbahan kemasan plastik daur ulang yang kuat dan estetik.': 'Eco-friendly shopping bags, wallets, and tissue holders crafted by Desa Marga Mulya PKK women from durable, aesthetic recycled plastic packaging.',
        'Kerupuk Ikan & Udang Rebon Khas Mauk': 'Mauk Signature Fish & Rebon Shrimp Crackers',
        'Kerupuk renyah olahan ikan segar dan udang rebon tangkapan nelayan Marga Mulya, diproses higienis tanpa bahan pengawet.': 'Crispy crackers made from fresh fish and rebon shrimp caught by Marga Mulya fishermen, hygienically processed with no preservatives.',
        'Terasi Udang Asli Marga Mulya': 'Authentic Marga Mulya Shrimp Paste',
        'Terasi udang rebon fermentasi alami dengan aroma khas yang menjadi bumbu andalan kuliner pesisir Tangerang.': 'Naturally fermented rebon shrimp paste with a signature aroma, a staple seasoning of coastal Tangerang cuisine.',
        'Bandeng Presto & Ikan Asin Pesisir': 'Coastal Soft-Bone Milkfish & Salted Fish',
        'Bandeng duri lunak bumbu kuning hasil budidaya tambak lokal, tersedia kemasan vakum tahan lama untuk oleh-oleh wisatawan.': 'Yellow-spiced soft-bone milkfish from local ponds, vacuum-packed for long-lasting tourist souvenirs.',

        // Kegiatan & Organisasi
        'L. Organisasi & Kegiatan Rutin Desa': 'L. Village Organizations & Routine Activities',
        'Informasi jadwal kegiatan masyarakat, PKK, Karang Taruna, Posyandu, dan aksi pelestarian pesisir.': 'Schedules for community activities, PKK, Youth Organization, Posyandu, and coastal conservation.',
        'Semua Agenda': 'All Agendas',
        'Kegiatan Rutin': 'Routine Activities',
        'Organisasi Desa': 'Village Organizations',
        'Berita Desa': 'Village News',
        'Aksi Tanam 500 Bibit Mangrove & Bersih Pantai': '500 Mangrove Planting & Beach Cleanup Action',
        'Kegiatan gotong royong rutin warga bersama relawan pemuda dan mahasiswa untuk merehabilitasi sabuk hijau mangrove penahan abrasi di pesisir Pantai Madhato sekaligus pembersihan sampah pantai.': 'Routine community mutual-aid with youth and university volunteers to rehabilitate the coastal mangrove greenbelt against abrasion at Madhato Beach along with beach cleanups.',
        'Jadwal Posyandu Balita & Lansia Melati 1-6': 'Melati 1–6 Toddler & Elderly Posyandu Schedule',
        'Pemeriksaan tumbuh kembang balita, pemberian vitamin A, imunisasi dasar bayi, serta pemeriksaan tekanan darah dan edukasi kesehatan bagi warga lansia di 6 titik Posyandu desa.': 'Toddler growth monitoring, vitamin A supplementation, basic infant immunization, and blood pressure checks plus health education for seniors across 6 village Posyandu posts.',
        'Pelatihan Pemasaran Digital UMKM Ibu PKK': 'PKK Women MSME Digital Marketing Training',
        'Pertemuan rutin ibu-ibu PKK membahas inovasi produk kerajinan daur ulang plastik, standarisasi kemasan pangan, dan pengunggahan katalog produk ke portal website resmi desa.': 'Routine PKK women gathering covering recycled plastic craft innovation, food packaging standards, and uploading product catalogs to the official village website.',
        'Rapat Koordinasi Kelompok Tani & Nelayan Mulya Jaya': 'Mulya Jaya Farmer & Fisherman Coordination Meeting',
        'Forum musyawarah petani sawah dan pembudidaya tambak terkait jadwal pengairan, penanggulangan hama, pemantauan pasang laut, dan distribusi bantuan bibit.': 'Discussion forum for rice farmers and pond cultivators covering irrigation schedules, pest control, tide monitoring, and seed aid distribution.',
        'Karang Taruna & Mitra Kampus': 'Youth Org & Campus Partners',
        'Kader Posyandu & Puskesmas Pembantu': 'Posyandu Cadres & Auxiliary Health Center',
        'Tim Penggerak PKK Desa Marga Mulya': 'Desa Marga Mulya PKK Movement Team',
        'Gapoktan & Nelayan Mulya Jaya': 'Mulya Jaya Farmer & Fisherman Association',

        // Galeri (Judul & Keterangan Lengkap)
        'Galeri Dokumentasi Desa Marga Mulya': 'Documentation Gallery of Desa Marga Mulya',
        'Dokumentasi visual potensi pesisir, kegiatan warga, produk UMKM, dan pembangunan desa.': 'Visual documentation of coastal potential, community events, MSMEs, and village infrastructure.',
        'Semua Foto': 'All Photos',
        'Wisata': 'Tourism',
        'Lingkungan': 'Environment',
        'UMKM': 'MSME',
        'Budaya': 'Culture',
        'Infrastruktur': 'Infrastructure',
        'Layanan Posyandu Balita Desa': 'Village Toddler Posyandu Service',
        'Kegiatan rutin penimbangan balita dan penyuluhan gizi di Posyandu Melati. (Foto: Kanoman123 / Wikimedia Commons CC BY-SA 4.0)': 'Routine toddler weighing and nutrition counseling at Posyandu Melati. (Photo: Kanoman123 / Wikimedia Commons CC BY-SA 4.0)',
        'Kegiatan rutin penimbangan balita dan penyuluhan gizi di Posyandu Melati.': 'Routine toddler weighing and nutrition counseling at Posyandu Melati.',
        'Produk Kerajinan Daur Ulang PKK': 'PKK Recycled Handicraft Products',
        'Karya kerajinan anyaman dan olahan lokal dari UMKM warga desa. (Foto: Abdulrohmatt / Wikimedia Commons CC BY-SA 4.0)': 'Woven handicrafts and local food creations by village MSMEs. (Photo: Abdulrohmatt / Wikimedia Commons CC BY-SA 4.0)',
        'Berbagai hasil karya tas daur ulang dan olahan laut dari UMKM lokal warga.': 'Various recycled bags and seafood products from local village MSMEs.',
        'Penanaman Bibit Bakau Pesisir': 'Coastal Mangrove Seedling Planting',
        'Warga dan relawan bergotong royong menanam bibit mangrove untuk mencegah abrasi. (Foto: Irwandi / Wikimedia Commons CC BY-SA)': 'Residents and volunteers working together planting mangrove seedlings to prevent abrasion. (Photo: Irwandi / Wikimedia Commons CC BY-SA)',
        'Warga dan relawan bergotong royong menanam bibit mangrove untuk mencegah abrasi.': 'Residents and volunteers working together planting mangrove seedlings to prevent abrasion.',
        'Panorama Sunset Pantai Madhato': 'Madhato Beach Sunset Panorama',
        'Suasana sore hari di pesisir Pantai Pasir Putih Madhato Desa Marga Mulya. (Foto: David Gor / Unsplash)': 'Afternoon scenery along the coast of Madhato White Sand Beach, Desa Marga Mulya. (Photo: David Gor / Unsplash)',
        'Suasana sore hari di pesisir Pantai Pasir Putih Madhato Desa Marga Mulya.': 'Afternoon scenery along the coast of Madhato White Sand Beach, Desa Marga Mulya.',
        'Peningkatan Jalan Cor Beton Desa': 'Village Concrete Road Upgrade',
        'Peningkatan akses jalan desa untuk memperlancar distribusi hasil tambak dan pertanian. (Foto: Ayadi Ghaith / Unsplash)': 'Village road access upgrade to support aquaculture and agricultural distribution. (Photo: Ayadi Ghaith / Unsplash)',
        'Pembangunan betonisasi jalan lingkungan untuk memperlancar akses hasil tambak dan pertanian.': 'Concrete neighborhood road construction to improve aquaculture and agricultural transport access.',

        // Kontak & Options
        'Kontak, Aspirasi & Usulan Pembaruan Data': 'Contact, Aspirations & Data Update Proposals',
        'Hubungi Balai Desa Marga Mulya, laporkan kondisi lapangan, atau usulkan pembaruan data statistik (akan tampil setelah disetujui Admin Desa).': 'Contact Desa Marga Mulya Office, report field conditions, or propose statistical data updates (published upon Admin approval).',
        'Kantor Pemerintah Desa': 'Village Government Office',
        'Alamat:': 'Address:',
        'Telepon / WhatsApp:': 'Phone / WhatsApp:',
        'Email:': 'Email:',
        'Jam Pelayanan:': 'Service Hours:',
        'Formulir Aspirasi, Laporan & Usulan Data': 'Aspiration, Report & Data Update Form',
        'Nama Lengkap / Jabatan (RT/RW) *': 'Full Name / Position (RT/RW) *',
        'No. HP / WhatsApp / Email *': 'Phone / WhatsApp / Email *',
        'Kategori Pesan *': 'Message Category *',
        'Judul / Subjek *': 'Title / Subject *',
        'Isi Pesan / Alasan & Bukti Lapangan *': 'Message / Reason & Field Evidence *',
        'Kirim Pesan Sekarang': 'Send Message Now',
        'Formulir Usulan Perubahan Data Statistik (Menunggu Persetujuan Admin)': 'Statistical Data Update Proposal Form (Awaiting Admin Approval)',
        'Pilih Data yang Ingin Diperbarui': 'Select Data Item to Update',
        'Angka Baru Usulan': 'Proposed New Value',
        'Kode tiket tidak ditemukan.': 'Ticket code not found.',
        'Lampiran Foto Bukti Lapangan (Opsional)': 'Field Evidence Photo Attachment (Optional)',
        'Format JPG, PNG, atau WEBP (maksimal 2 MB). Membantu admin memverifikasi laporan atau usulan data Anda.': 'JPG, PNG, or WEBP format (max 2 MB). Helps admin verify your report or data proposal.',
        'Hapus foto': 'Remove photo',
        'Bukti Foto Lapangan:': 'Field Evidence Photo:',
        'Layanan Umum & Surat': 'General Services & Letters',
        'Laporan Infrastruktur / Jalan': 'Infrastructure / Road Report',
        'Usulan Pembaruan Data Statistik (Butuh ACC Admin)': 'Data Update Proposal (Requires Admin Approval)',
        'Pendaftaran UMKM / Info Wisata': 'MSME Registration / Tourism Info',
        'Lingkungan & Kebersihan Pesisir': 'Environment & Coastal Cleanliness',
        'Saran & Masukan': 'Suggestions & Feedback',

        // Chatbot TIMO & Footer
        'Tanya TIMO': 'Ask TIMO',
        'TIMO - The Timor Deer - Asisten Desa': 'TIMO - The Timor Deer - Village Assistant',
        'Terhubung langsung ke data CMS Desa': 'Connected directly to Village CMS database',
        'Halo! Saya TIMO asisten virtual Desa Marga Mulya!. Pilih topik cepat atau ketik pertanyaan Anda:': 'Hello! I am TIMO, the virtual assistant of Desa Marga Mulya! Pick a quick topic or type your question:',
        'Wisata & Budaya': 'Tourism & Culture',
        'Produk UMKM': 'MSME Products',
        'Data Penduduk': 'Population Data',
        'Indeks Kemendes': 'Kemendes Index',
        'Jadwal Kegiatan': 'Activity Schedule',
        'Kirim': 'Send',
        'Navigasi Cepat': 'Quick Navigation',
        'Kontak Pemerintah Desa': 'Village Government Contact',
        'Profil & Geografis Desa': 'Village Profile & Geography',
        'Informasi & Statistik Warga': 'Citizen Information & Statistics',
        'Wisata Pesisir & Etalase UMKM': 'Coastal Tourism & MSME Showcase',
        'Agenda & Organisasi Rutin': 'Routine Agendas & Organizations',
        'Layanan Aspirasi Warga': 'Citizen Aspiration Service',
        'Sumber Data & Atribusi Aset:': 'Data Sources & Asset Attribution:',
        'Data Wilayah BPS & Disdukcapil Kab. Tangerang, Indeks Kemendes PDTT, Cuaca Open-Meteo API, Peta Esri & OpenStreetMap, Ikon Lucide, serta Foto CC/Gratis (Unsplash & Wikimedia Commons).': 'Regional Data from BPS & Civil Registry of Tangerang Regency, Kemendes PDTT Index, Open-Meteo Weather API, Esri & OpenStreetMap Maps, Lucide Icons, and CC/Free Photos (Unsplash & Wikimedia Commons).',
    };

    const tooltipEn = {
        'Ringkasan & info terkini': 'Summary & latest updates',
        'Visi, geografi & aparat': 'Vision, geography & officials',
        'Statistik & Indeks Kemendes': 'Statistics & Kemendes Index',
        'Destinasi, budaya & produk': 'Destinations, culture & products',
        'Agenda rutin & organisasi': 'Routine agendas & organizations',
        'Dokumentasi foto desa': 'Village photo documentation',
        'Aspirasi & usulan data': 'Aspirations & data proposals',
    };

    const placeholderDict = {
        'Masukkan kode tiket...': 'Enter ticket code...',
        'Cari wisata, UMKM, budaya...': 'Search tourism, MSME, culture...',
        'Tanya info desa...': 'Ask about the village...',
        'Contoh: Pembaruan data jalan rusak RW 02': 'e.g., Damaged road data update in RW 02',
        'Jelaskan detail laporan atau alasan pembaruan data...': 'Describe report details or reason for data update...',
    };

    const unitDict = {
        'Jiwa': 'People', 'Orang': 'People', 'Rumah': 'Houses', 'Pasangan': 'Couples',
        'Kasus': 'Cases', 'Siswa': 'Students', 'Guru': 'Teachers', 'Lembaga': 'Institutions',
        'Warga Belajar': 'Learners', 'Ekor': 'Heads', 'Kelompok': 'Groups', 'Ton/Tahun': 'Tons/Year',
        'Poin': 'Points', 'Unit': 'Units', 'Km': 'Km', 'Ha': 'Ha', 'KK': 'KK', '%': '%'
    };

    const patternRules = [
        [/^Semua \((\d+)\)$/i, 'All ($1)'],
        [/^Wisata(?: Desa)? \((\d+)\)$/i, 'Tourism ($1)'],
        [/^UMKM(?: & Produk Lokal)? \((\d+)\)$/i, 'MSME ($1)'],
        [/^Budaya(?: & Kesenian)? \((\d+)\)$/i, 'Culture ($1)'],
        [/^(\d+)% Selesai Ditangani$/i, '$1% Resolved'],
        [/^Luas Wilayah \((.+)\)$/i, 'Total Area ($1)'],
        [/^Kode Wilayah:\s*(.+)$/i, 'Region Code: $1'],
        [/^Status:\s*Desa Maju \(Kemendes PDTT\)$/i, 'Status: Advanced Village (Kemendes PDTT)'],
        [/^Jadwal:\s*(.+)$/i, 'Schedule: $1'],
        [/^Cuaca (.+)$/i, 'Weather of $1'],
        [/^Tiket Masuk Rp (.+)$/i, 'Entry Ticket IDR $1'],
        [/^Gratis \/ Paket Edukasi Rp (.+)$/i, 'Free / Edu Package IDR $1'],
        [/^Gratis \/ Wisata Kampung$/i, 'Free / Village Tour'],
        [/^Gratis untuk Warga$/i, 'Free for Residents'],
        [/^Acara Tahunan Desa$/i, 'Annual Village Event'],
        [/^Undangan Komunitas$/i, 'Community Invitation'],
        [/^Mulai Rp (.+)$/i, 'From IDR $1'],
        [/^Rp (.+)$/i, 'IDR $1'],
        [/^Setiap Minggu ke-4 \/ Bulan$/i, 'Every 4th Sunday / Month'],
        [/^Tanggal 10 Setiap Bulan \(08\.00 WIB\)$/i, '10th of Every Month (08:00 WIB)'],
        [/^Rutin Kamis Minggu ke-2$/i, 'Every 2nd Thursday'],
        [/^Awal Bulan \(19\.30 WIB\)$/i, 'Start of Month (19:30 WIB)'],
        [/^(.+)•\s*(.+)$/i, (m, a, b) => `${exactDict[a.trim()] || a.trim()} • ${exactDict[b.trim()] || b.trim()}`],
        [/^(.+):\s*$/i, (m, p1) => `${exactDict[p1 + ':'] ? exactDict[p1 + ':'] : (exactDict[p1] || p1)}: `],
        [/^([\d.,]+)\s+(Jiwa|Orang|Rumah|Pasangan|Kasus|Siswa|Guru|Lembaga|Warga Belajar|Ekor|Kelompok|Ton\/Tahun|Poin|Unit|Km|Ha|KK|%)$/i,
            (m, num, u) => `${num} ${unitDict[u] || u}`],
    ];

    const origTextMap = new WeakMap();
    const origPhMap = new WeakMap();
    const origTipMap = new WeakMap();

    const translateText = (raw) => {
        const trimmed = raw.trim();
        if (!trimmed) return raw;
        if (exactDict[trimmed]) {
            return raw.replace(trimmed, exactDict[trimmed]);
        }
        for (const [regex, rep] of patternRules) {
            if (regex.test(trimmed)) {
                const replaced = typeof rep === 'function' ? trimmed.replace(regex, rep) : trimmed.replace(regex, rep);
                return raw.replace(trimmed, replaced);
            }
        }
        return raw;
    };

    const applyLang = (lang) => {
        document.documentElement.lang = lang;
        langBtn.textContent = lang === 'en' ? 'EN ✓' : 'ID / EN';

        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
            acceptNode: (node) => {
                const p = node.parentElement;
                if (!p) return NodeFilter.FILTER_REJECT;
                if (['SCRIPT', 'STYLE', 'CODE'].includes(p.tagName)) return NodeFilter.FILTER_REJECT;
                if (['cw-clock-time', 'cw-clock-date', 'cw-temp', 'cw-condition', 'cw-wind', 'cw-updated-at', 'btn-toggle-lang', 'btn-toggle-text', 'btn-toggle-contrast'].includes(p.id)) {
                    return NodeFilter.FILTER_REJECT;
                }
                return node.nodeValue.trim() ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
            }
        });

        const nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);

        nodes.forEach((node) => {
            if (!origTextMap.has(node)) origTextMap.set(node, node.nodeValue);
            const orig = origTextMap.get(node);
            node.nodeValue = lang === 'en' ? translateText(orig) : orig;
        });

        document.querySelectorAll('[data-tooltip]').forEach((el) => {
            const cur = el.getAttribute('data-tooltip') || '';
            if (!origTipMap.has(el) && cur) origTipMap.set(el, cur);
            const orig = origTipMap.get(el) || '';
            if (orig) el.setAttribute('data-tooltip', lang === 'en' ? (tooltipEn[orig] || orig) : orig);
        });

        document.querySelectorAll('input[placeholder], textarea[placeholder]').forEach((el) => {
            const ph = el.getAttribute('placeholder') || '';
            if (!origPhMap.has(el) && ph) origPhMap.set(el, ph);
            const orig = origPhMap.get(el) || '';
            if (orig) el.setAttribute('placeholder', lang === 'en' ? (placeholderDict[orig] || orig) : orig);
        });

        document.querySelectorAll('.t-clear-placeholder').forEach((el) => {
            if (!origPhMap.has(el)) origPhMap.set(el, el.textContent);
            const orig = origPhMap.get(el) || '';
            el.textContent = lang === 'en' ? (placeholderDict[orig.trim()] || orig) : orig;
        });

        window.dispatchEvent(new CustomEvent('eq:langchange', { detail: { lang } }));
    };

    let currentLang = localStorage.getItem('eq_lang') || 'id';
    if (currentLang === 'en') applyLang('en');

    langBtn.addEventListener('click', () => {
        currentLang = currentLang === 'id' ? 'en' : 'id';
        localStorage.setItem('eq_lang', currentLang);
        applyLang(currentLang);
    });
});