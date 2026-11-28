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
        'Baik': 'Good',
        'Aktif Bulanan': 'Active Monthly',
        'Aktif Pagi': 'Active Morning',
        'Aktif Swadaya': 'Community Active',

        // Potensi, Kegiatan, Galeri, Kontak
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
        'L. Organisasi & Kegiatan Rutin Desa': 'L. Village Organizations & Routine Activities',
        'Informasi jadwal kegiatan masyarakat, PKK, Karang Taruna, Posyandu, dan aksi pelestarian pesisir.': 'Schedules for community activities, PKK, Youth Organization, Posyandu, and coastal conservation.',
        'Semua Agenda': 'All Agendas',
        'Kegiatan Rutin': 'Routine Activities',
        'Organisasi Desa': 'Village Organizations',
        'Berita Desa': 'Village News',
        'Galeri Dokumentasi Desa Marga Mulya': 'Documentation Gallery of Desa Marga Mulya',
        'Dokumentasi visual potensi pesisir, kegiatan warga, produk UMKM, dan pembangunan desa.': 'Visual documentation of coastal potential, community events, MSMEs, and village infrastructure.',
        'Semua Foto': 'All Photos',
        'Wisata': 'Tourism',
        'Lingkungan': 'Environment',
        'UMKM': 'MSME',
        'Budaya': 'Culture',
        'Infrastruktur': 'Infrastructure',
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

        // Select Options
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

        // Tooltip menu navbar
        document.querySelectorAll('[data-tooltip]').forEach((el) => {
            const cur = el.getAttribute('data-tooltip') || '';
            if (!origTipMap.has(el) && cur) origTipMap.set(el, cur);
            const orig = origTipMap.get(el) || '';
            if (orig) el.setAttribute('data-tooltip', lang === 'en' ? (tooltipEn[orig] || orig) : orig);
        });

        // Placeholder input, textarea, & .t-clear-placeholder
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