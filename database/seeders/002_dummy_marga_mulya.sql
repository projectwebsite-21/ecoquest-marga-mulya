-- PENGATURAN UMUM & A. KONDISI GEOGRAFIS
INSERT INTO village_settings (key_name, label, value_text, group_name) VALUES
('nama_desa', 'Nama Desa', 'Desa Marga Mulya', 'umum'),
('kecamatan', 'Kecamatan', 'Kecamatan Mauk', 'umum'),
('kabupaten', 'Kabupaten / Kota', 'Kabupaten Tangerang', 'umum'),
('provinsi', 'Provinsi', 'Banten', 'umum'),
('tagline', 'Slogan / Tagline Website', 'Pesisir Asri, Ekonomi Mandiri, Informasi Transparan', 'umum'),
('deskripsi_singkat', 'Deskripsi Singkat Hero', 'Portal resmi informasi pemerintahan, statistik warga, potensi ekowisata pesisir, dan etalase UMKM lokal Desa Marga Mulya.', 'umum'),
('visi', 'Visi Desa', 'Terwujudnya Desa Marga Mulya yang maju, mandiri, religius, sejahtera, dan berkelanjutan berbasis potensi pesisir dan ekonomi kerakyatan.', 'profil'),
('misi', 'Misi Desa', '1. Meningkatkan kualitas pelayanan publik desa berbasis digital dan transparan.\n2. Mengembangkan potensi ekowisata pesisir dan UMKM lokal.\n3. Memperkuat ketahanan lingkungan pesisir serta kualitas kesehatan dan pendidikan warga.', 'profil'),
('alamat_kantor', 'Alamat Balai Desa', 'Jl. Raya Marga Mulya No. 01, Kec. Mauk, Kab. Tangerang, Banten 15530', 'kontak'),
('telepon_desa', 'Telepon / WhatsApp Layanan', '+62 812-3456-7890', 'kontak'),
('email_desa', 'Email Resmi Desa', 'pemdes@margamulya-mauk.desa.id', 'kontak'),
('jam_layanan', 'Jam Pelayanan Kantor', 'Senin - Jumat, 08.00 - 15.30 WIB', 'kontak'),
('luas_wilayah', 'Luas Wilayah Total (Ha)', '362.00 Ha', 'geografis'),
('batas_utara', 'Batas Wilayah Utara', 'Laut Jawa (Pesisir Utara Tangerang)', 'geografis'),
('batas_timur', 'Batas Wilayah Timur', 'Desa Tanjung Anom', 'geografis'),
('batas_selatan', 'Batas Wilayah Selatan', 'Desa Banyu Asih', 'geografis'),
('batas_barat', 'Batas Wilayah Barat', 'Desa Mauk Barat', 'geografis'),
('jumlah_rw', 'Jumlah Rukun Warga (RW)', '5', 'pemerintahan'),
('jumlah_rt', 'Jumlah Rukun Tetangga (RT)', '25', 'pemerintahan'),
('koordinat_lat', 'Latitude Pusat Desa', '-6.0468000', 'geografis'),
('koordinat_lng', 'Longitude Pusat Desa', '106.5162000', 'geografis')
ON DUPLICATE KEY UPDATE value_text = VALUES(value_text);

-- A. PENGGUNAAN LAHAN
INSERT INTO land_uses (category_name, area_hectares, year) VALUES
('Persawahan', 112.00, 2026),
('Perkebunan & Tambak Pesisir', 98.50, 2026),
('Pemukiman Warga', 85.50, 2026),
('Pekarangan', 28.00, 2026),
('Prasarana Umum Lainnya', 25.50, 2026),
('Taman & Ruang Terbuka', 6.50, 2026),
('Perkuburan', 3.50, 2026),
('Perkantoran Pemerintahan', 2.50, 2026);

-- B. PEMERINTAHAN DESA (APARAT DESA & KECAMATAN)
INSERT INTO officials (name, position, level, gender, education, status, display_order) VALUES
('H. Abu Bakar', 'Kepala Desa', 'desa', 'L', 'S1', 'Aktif', 1),
('Ahmad Fauzi, S.AP', 'Sekretaris Desa', 'desa', 'L', 'S1', 'Aktif', 2),
('Siti Aminah', 'Kaur Keuangan', 'desa', 'P', 'D3', 'Aktif', 3),
('Dedi Kurniawan', 'Kaur Umum & Perencanaan', 'desa', 'L', 'SLTA', 'Aktif', 4),
('Hendrik Saputra', 'Kasi Pemerintahan', 'desa', 'L', 'S1', 'Aktif', 5),
('Nurhayati', 'Kasi Kesejahteraan & Pelayanan', 'desa', 'P', 'SLTA', 'Aktif', 6),
('Drs. Wahyu Pratama', 'Camat Pembina Wilayah (Kecamatan)', 'kecamatan', 'L', 'S1', 'PNS Aktif', 7),
('Rina Marlina, S.Sos', 'Kasi Pemberdayaan Masyarakat (Kecamatan)', 'kecamatan', 'P', 'S1', 'PNS Aktif', 8);

-- B, D, E, F, H. FASILITAS DESA
INSERT INTO facilities (category, sub_type, name, quantity, condition_note, latitude, longitude) VALUES
('pemerintahan', 'Kantor Pemerintahan', 'Kantor Pemerintah Desa Marga Mulya', 1, 'Baik', -6.0468000, 106.5162000),
('pemerintahan', 'Balai Desa', 'Balai Serbaguna Marga Mulya', 1, 'Baik', -6.0469500, 106.5163500),
('keamanan', 'Pos Polisi', 'Pos Polsubsektor Pesisir Mauk', 1, 'Aktif', -6.0481000, 106.5150000),
('keamanan', 'Pos Kamling', 'Pos Ronda / Kamling Tersebar (25 RT)', 12, 'Aktif Swadaya', -6.0472000, 106.5171000),
('ibadah', 'Masjid', 'Masjid Jami Al-Muttaqin & Masjid Desa', 6, 'Baik', -6.0461000, 106.5168000),
('ibadah', 'Mushola', 'Mushola Tingkat RT/RW', 14, 'Baik', -6.0475000, 106.5148000),
('ibadah', 'Gereja / Rumah Ibadah Lain', 'Rumah Doa Masyarakat Sekitar', 1, 'Baik', -6.0490000, 106.5180000),
('pendidikan', 'SD / MI', 'SDN Marga Mulya I, II, III & MI Swasta', 4, '32 Ruang Kelas', -6.0458000, 106.5159000),
('pendidikan', 'SLTP / MTs', 'SMPN & MTs Swasta Marga Mulya', 2, '16 Ruang Kelas', -6.0479000, 106.5174000),
('pendidikan', 'SLTA / SMK / MA', 'SMK Kelautan & Perikanan Marga Mulya', 1, '12 Ruang Kelas', -6.0485000, 106.5142000),
('kesehatan', 'Puskesmas Pembantu', 'Pustu Desa Marga Mulya', 1, 'Aktif', -6.0464000, 106.5155000),
('kesehatan', 'Posyandu', 'Posyandu Melati 1 s.d. 6', 6, 'Aktif Bulanan', -6.0470000, 106.5166000),
('kesehatan', 'Praktik Dokter / Bidan', 'Praktik Bidan Desa & Klinik Pratama', 3, 'Baik', -6.0473000, 106.5160000),
('kesehatan', 'Apotek', 'Apotek Rakyat & Toko Obat Desa', 2, 'Baik', -6.0462000, 106.5151000),
('ekonomi', 'Pasar Tradisional', 'Pasar Pagi Marga Mulya', 1, 'Aktif', -6.0452000, 106.5147000),
('ekonomi', 'Pasar Tanpa Bangunan', 'Tempat Pelelangan Ikan (TPI) Pesisir', 1, 'Aktif Pagi', -6.0415000, 106.5158000),
('ekonomi', 'Koperasi / KUD', 'Koperasi Nelayan & KUD Mulya Sejahtera', 2, 'Aktif', -6.0465000, 106.5161000);

-- B, C, D, E, F, G, H, I. DATA STATISTIK LENGKAP
INSERT INTO statistic_items (domain, sub_group, label, value_number, unit, year) VALUES
-- B. Pemerintahan & Keamanan
('pemerintahan', 'Aparat & Keamanan', 'Aparat Pemerintah Desa', 6, 'Orang', 2026),
('pemerintahan', 'Aparat & Keamanan', 'Anggota Linmas Desa', 25, 'Orang', 2026),
('pemerintahan', 'Aparat & Keamanan', 'Rukun Warga (RW)', 5, 'Unit', 2026),
('pemerintahan', 'Aparat & Keamanan', 'Rukun Tetangga (RT)', 25, 'Unit', 2026),

-- C. Kependudukan & Angkatan Kerja
('kependudukan', 'Demografi Dasar', 'Jumlah Penduduk Laki-laki', 3840, 'Jiwa', 2026),
('kependudukan', 'Demografi Dasar', 'Jumlah Penduduk Perempuan', 3702, 'Jiwa', 2026),
('kependudukan', 'Demografi Dasar', 'Jumlah Kepala Keluarga (KK)', 2185, 'KK', 2026),
('kependudukan', 'Tenaga Kerja', 'Tenaga Kerja Usia 18-56 Tahun', 4310, 'Orang', 2026),
('kependudukan', 'Tenaga Kerja', 'Pencari Kerja Terdaftar', 315, 'Orang', 2026),
('kependudukan', 'Mata Pencaharian', 'Nelayan & Pembudidaya Tambak', 890, 'Orang', 2026),
('kependudukan', 'Mata Pencaharian', 'Petani', 620, 'Orang', 2026),
('kependudukan', 'Mata Pencaharian', 'Karyawan Swasta', 1120, 'Orang', 2026),
('kependudukan', 'Mata Pencaharian', 'Pengrajin & Pelaku UMKM', 145, 'Orang', 2026),
('kependudukan', 'Mata Pencaharian', 'Guru / Tenaga Pendidik', 68, 'Orang', 2026),
('kependudukan', 'Mata Pencaharian', 'PNS', 45, 'Orang', 2026),
('kependudukan', 'Mata Pencaharian', 'TNI & POLRI', 20, 'Orang', 2026),
('kependudukan', 'Mata Pencaharian', 'Buruh Harian & Wiraswasta Lainnya', 1402, 'Orang', 2026),
('kependudukan', 'Tingkat Pendidikan Penduduk', 'Belum/Tidak Tamat SD', 640, 'Orang', 2026),
('kependudukan', 'Tingkat Pendidikan Penduduk', 'Tamat SD / Sederajat', 1820, 'Orang', 2026),
('kependudukan', 'Tingkat Pendidikan Penduduk', 'Tamat SLTP / Sederajat', 1940, 'Orang', 2026),
('kependudukan', 'Tingkat Pendidikan Penduduk', 'Tamat SLTA / Sederajat', 2150, 'Orang', 2026),
('kependudukan', 'Tingkat Pendidikan Penduduk', 'Diploma / Sarjana (D1-S2)', 412, 'Orang', 2026),
('kependudukan', 'Perkawinan', 'Jumlah Pernikahan (Tahun Berjalan)', 64, 'Pasangan', 2026),
('kependudukan', 'Perkawinan', 'Jumlah Perceraian (Tahun Berjalan)', 9, 'Kasus', 2026),

-- D. Agama (Statistik Kependudukan Netral)
('agama', 'Pemeluk Agama', 'Islam', 7415, 'Jiwa', 2026),
('agama', 'Pemeluk Agama', 'Protestan', 52, 'Jiwa', 2026),
('agama', 'Pemeluk Agama', 'Buddha', 35, 'Jiwa', 2026),
('agama', 'Pemeluk Agama', 'Katolik', 28, 'Jiwa', 2026),
('agama', 'Pemeluk Agama', 'Hindu', 12, 'Jiwa', 2026),

-- E. Pendidikan (Guru, Murid & Non-Formal)
('pendidikan', 'Formal SD/MI', 'Jumlah Murid SD/MI', 920, 'Siswa', 2026),
('pendidikan', 'Formal SD/MI', 'Jumlah Guru SD/MI', 48, 'Guru', 2026),
('pendidikan', 'Formal SLTP/MTs', 'Jumlah Murid SLTP/MTs', 480, 'Siswa', 2026),
('pendidikan', 'Formal SLTP/MTs', 'Jumlah Guru SLTP/MTs', 28, 'Guru', 2026),
('pendidikan', 'Formal SLTA/SMK', 'Jumlah Murid SLTA/SMK', 340, 'Siswa', 2026),
('pendidikan', 'Formal SLTA/SMK', 'Jumlah Guru SLTA/SMK', 22, 'Guru', 2026),
('pendidikan', 'Non-Formal & Paket', 'Lembaga Kursus (Komputer/Menjahit/Bahasa/Montir)', 5, 'Lembaga', 2026),
('pendidikan', 'Non-Formal & Paket', 'Peserta Pendidikan Paket A, B, C', 78, 'Warga Belajar', 2026),

-- F. Kesehatan & Sanitasi
('kesehatan', 'Tenaga Kesehatan', 'Dokter Umum', 2, 'Orang', 2026),
('kesehatan', 'Tenaga Kesehatan', 'Bidan Desa', 4, 'Orang', 2026),
('kesehatan', 'Tenaga Kesehatan', 'Perawat', 5, 'Orang', 2026),
('kesehatan', 'Tenaga Kesehatan', 'Dukun Bayi Terlatih (Mitra Bidan)', 2, 'Orang', 2026),
('kesehatan', 'Gizi & Imunisasi', 'Cakupan Imunisasi Dasar Lengkap Bayi', 94, '%', 2026),
('kesehatan', 'Gizi & Imunisasi', 'Balita dengan Status Gizi Baik', 91, '%', 2026),
('kesehatan', 'Sanitasi & Air Bersih', 'Rumah Tangga Akses Air Bersih Layak', 1800, 'KK', 2026),
('kesehatan', 'Sanitasi & Air Bersih', 'Rumah Layak Huni (Permanen/Semi)', 1945, 'Rumah', 2026),
('kesehatan', 'Sanitasi & Air Bersih', 'Rumah dengan Jamban Sehat (Septic Tank)', 1820, 'Rumah', 2026),
('kesehatan', 'Sanitasi & Air Bersih', 'Pengguna Bahan Bakar Gas LPG', 2090, 'KK', 2026),
('kesehatan', 'Program KB', 'Pasangan Usia Subur (PUS)', 1640, 'Pasangan', 2026),
('kesehatan', 'Program KB', 'Peserta KB Aktif', 1280, 'Pasangan', 2026),

-- G. Pertanian & Peternakan
('pertanian', 'Pengairan Sawah', 'Sawah Irigasi Teknis & Setengah Teknis', 68, 'Ha', 2026),
('pertanian', 'Pengairan Sawah', 'Sawah Tadah Hujan', 44, 'Ha', 2026),
('pertanian', 'Produksi Tanaman', 'Padi (Luas Panen 112 Ha)', 580, 'Ton/Tahun', 2026),
('pertanian', 'Produksi Tanaman', 'Buah-buahan (Kelapa & Mangga)', 110, 'Ton/Tahun', 2026),
('pertanian', 'Produksi Tanaman', 'Sayuran Pesisir', 95, 'Ton/Tahun', 2026),
('pertanian', 'Produksi Tanaman', 'Ketela / Umbi-umbian', 65, 'Ton/Tahun', 2026),
('pertanian', 'Produksi Tanaman', 'Jagung', 42, 'Ton/Tahun', 2026),
('pertanian', 'Kelembagaan', 'Jumlah Kelompok Tani & Nelayan', 8, 'Kelompok', 2026),
('peternakan', 'Ternak Besar', 'Kambing & Domba', 420, 'Ekor', 2026),
('peternakan', 'Ternak Besar', 'Sapi', 48, 'Ekor', 2026),
('peternakan', 'Ternak Besar', 'Kerbau', 34, 'Ekor', 2026),
('peternakan', 'Unggas', 'Ayam Kampung & Ras', 6800, 'Ekor', 2026),
('peternakan', 'Unggas', 'Itik / Bebek Tambak', 1450, 'Ekor', 2026),
('peternakan', 'Unggas', 'Burung Puyuh', 600, 'Ekor', 2026),

-- H. Ekonomi
('ekonomi', 'Industri & Kerajinan', 'Industri Menengah (Olahan Laut/Kayu/Konveksi)', 4, 'Unit', 2026),
('ekonomi', 'Industri & Kerajinan', 'Industri Kecil / Kerajinan Rumah Tangga', 65, 'Unit', 2026),
('ekonomi', 'Keuangan & Perdagangan', 'Agen Bank / Lembaga Keuangan Mikro', 8, 'Unit', 2026),
('ekonomi', 'Keuangan & Perdagangan', 'Toko / Minimarket & Sarana Perdagangan', 5, 'Unit', 2026),
('ekonomi', 'Pajak & Energi', 'Realisasi Penerimaan PBB Desa', 88.50, '%', 2026),
('ekonomi', 'Pajak & Energi', 'Rumah Tangga Terpasang Listrik PLN', 2165, 'KK', 2026),

-- I. Infrastruktur Jalan
('infrastruktur', 'Status Jalan', 'Jalan Desa', 12.40, 'Km', 2026),
('infrastruktur', 'Status Jalan', 'Jalan Antar Desa', 4.50, 'Km', 2026),
('infrastruktur', 'Status Jalan', 'Jalan Kabupaten', 3.80, 'Km', 2026),
('infrastruktur', 'Jenis Permukaan', 'Jalan Beton / Cor', 8.40, 'Km', 2026),
('infrastruktur', 'Jenis Permukaan', 'Jalan Aspal', 7.50, 'Km', 2026),
('infrastruktur', 'Jenis Permukaan', 'Jalan Sirtu / Makadam', 2.60, 'Km', 2026),
('infrastruktur', 'Jenis Permukaan', 'Jalan Tanah', 2.20, 'Km', 2026);


-- KEMENDES PDTT (6 DIMENSI INDEKS DESA) & STATISTIK MASALAH PRIORITAS
INSERT INTO statistic_items (domain, sub_group, label, value_number, unit, year) VALUES
('indeks_desa', '6 Dimensi Indeks Desa', 'Tata Kelola Pemerintahan Desa (Unggul)', 84.50, '%', 2026),
('indeks_desa', '6 Dimensi Indeks Desa', 'Dimensi Sosial & Kemasyarakatan (Unggul)', 81.20, '%', 2026),
('indeks_desa', '6 Dimensi Indeks Desa', 'Dimensi Layanan Dasar', 74.60, '%', 2026),
('indeks_desa', '6 Dimensi Indeks Desa', 'Dimensi Aksesibilitas Wilayah', 71.00, '%', 2026),
('indeks_desa', '6 Dimensi Indeks Desa', 'Dimensi Ekonomi & UMKM', 68.40, '%', 2026),
('indeks_desa', '6 Dimensi Indeks Desa', 'Dimensi Lingkungan & Ketahanan Abrasi', 61.50, '%', 2026),
('indeks_desa', 'Skor Komposit Kemendes', 'Skor Indeks Desa Marga Mulya (Status: MAJU)', 73.53, 'Poin', 2026),
('masalah_desa', 'Masalah Prioritas Desa', 'Jalan Desa Rusak Ringan & Berat', 4.20, 'Km', 2026),
('masalah_desa', 'Masalah Prioritas Desa', 'Lahan Pesisir / Tambak Rawan Abrasi', 18.50, 'Ha', 2026),
('masalah_desa', 'Masalah Prioritas Desa', 'Rumah Tangga Belum Akses Air Bersih Perpipaan', 385.00, 'KK', 2026),
('masalah_desa', 'Masalah Prioritas Desa', 'Rumah Belum Memiliki Jamban Sehat (Septic Tank)', 365.00, 'Rumah', 2026),
('masalah_desa', 'Masalah Prioritas Desa', 'Pencari Kerja Usia Produktif Belum Terserap', 315.00, 'Orang', 2026),
('masalah_desa', 'Masalah Prioritas Desa', 'Hunian Non-Permanen / Prioritas Bedah Rumah', 240.00, 'Rumah', 2026);

-- J, K, M. BUDAYA, WISATA & UMKM PRODUK LOKAL
INSERT INTO potentials (type, title, slug, description, price_info, contact_wa, address_location, latitude, longitude, image_url, is_featured) VALUES
('wisata', 'Pantai Pasir Putih Madhato', 'pantai-pasir-putih-madhato', 'Destinasi wisata pantai pesisir unggulan Desa Marga Mulya yang menawarkan panorama matahari terbenam, area bersantai keluarga, serta kuliner hasil laut segar dari nelayan setempat.', 'Tiket Masuk Rp 10.000', '6281234567891', 'Pesisir Utara Desa Marga Mulya, Mauk', -6.0398000, 106.5165000, '/assets/img/galeri-pantai.jpg', 1),
('wisata', 'Ekowisata Hutan Mangrove Marga Mulya', 'ekowisata-hutan-mangrove', 'Kawasan konservasi mangrove sekaligus edukasi lingkungan pesisir untuk menahan abrasi pantai, dilengkapi jalur tracking kayu dan spot penanaman bibit bakau bersama komunitas.', 'Gratis / Paket Edukasi Rp 25.000', '6281234567892', 'Blok Pesisir Timur, Desa Marga Mulya', -6.0405000, 106.5201000, '/assets/img/galeri-mangrove.jpg', 1),
('wisata', 'Wisata Pemancingan & Kuliner Tambak', 'wisata-pemancingan-tambak', 'Area pemancingan keluarga berbasis tambak bandeng dan udang warga dengan saung makan tradisional di tepi tambak.', 'Mulai Rp 20.000', '6281234567893', 'Kampung Bebulak, Desa Marga Mulya', -6.0432000, 106.5139000, '/assets/img/wisata-tambak.jpg', 0),
('budaya', 'Tradisi Sedekah Laut Nelayan', 'tradisi-sedekah-laut', 'Upacara syukuran tahunan masyarakat pesisir Desa Marga Mulya sebagai wujud rasa syukur atas hasil tangkapan laut dan doa keselamatan bersama.', 'Acara Tahunan Desa', '', 'Pelabuhan Nelayan Marga Mulya', -6.0412000, 106.5157000, '/assets/img/budaya-sedekah-laut.jpg', 1),
('budaya', 'Seni Rebana & Marawis Remaja Desa', 'seni-rebana-marawis', 'Kelompok seni musik tradisional Islami yang aktif tampil pada hari besar keagamaan, hajatan warga, dan penyambutan tamu desa.', 'Undangan Komunitas', '6281234567894', 'Balai Desa Marga Mulya', -6.0469000, 106.5163000, '/assets/img/budaya-rebana.jpg', 0),
('budaya', 'Sanggar Pencak Silat Tradisional', 'sanggar-pencak-silat', 'Pelatihan bela diri tradisional bagi generasi muda desa guna melestarikan warisan budaya lokal dan kedisiplinan remaja.', 'Gratis untuk Warga', '6281234567895', 'RW 03 Desa Marga Mulya', -6.0474000, 106.5152000, '/assets/img/budaya-silat.jpg', 0),
('umkm', 'Tas & Kerajinan Daur Ulang PKK', 'kerajinan-daur-ulang-pkk', 'Produk tas belanja, dompet, dan tempat tisu ramah lingkungan hasil kreasi ibu-ibu PKK Desa Marga Mulya berbahan kemasan plastik daur ulang yang kuat dan estetik.', 'Rp 25.000 - Rp 75.000', '6281234567896', 'Sekretariat PKK RW 02, Marga Mulya', -6.0465000, 106.5160000, '/assets/img/galeri-umkm.jpg', 1),
('umkm', 'Kerupuk Ikan & Udang Rebon Khas Mauk', 'kerupuk-ikan-rebon', 'Kerupuk renyah olahan ikan segar dan udang rebon tangkapan nelayan Marga Mulya, diproses higienis tanpa bahan pengawet.', 'Rp 18.000 / Kemasan 250gr', '6281234567897', 'Kampung Nelayan RW 01, Marga Mulya', -6.0428000, 106.5162000, '/assets/img/umkm-kerupuk.jpg', 1),
('umkm', 'Terasi Udang Asli Marga Mulya', 'terasi-udang-asli', 'Terasi udang rebon fermentasi alami dengan aroma khas yang menjadi bumbu andalan kuliner pesisir Tangerang.', 'Rp 15.000 / Bungkus', '6281234567898', 'RW 04 Desa Marga Mulya', -6.0445000, 106.5170000, '/assets/img/umkm-hasil-laut.jpg', 0),
('umkm', 'Bandeng Presto & Ikan Asin Pesisir', 'bandeng-presto-pesisir', 'Bandeng duri lunak bumbu kuning hasil budidaya tambak lokal, tersedia kemasan vakum tahan lama untuk oleh-oleh wisatawan.', 'Rp 35.000 / Ekor', '6281234567899', 'Kampung Bebulak RW 05, Marga Mulya', -6.0451000, 106.5135000, '/assets/img/umkm-bandeng.jpg', 1);


INSERT INTO potentials (type, title, slug, description, price_info, contact_wa, address_location, latitude, longitude, image_url, is_featured) VALUES ('wisata', 'Wisata Pedesaan Kampung Bebulak', 'wisata-kampung-bebulak', 'Kawasan pedesaan asri dan tenang di Desa Marga Mulya yang dikelilingi hamparan sawah, kebun kelapa, dan jalan setapak bernuansa klasik—terkenal juga dalam sejarah lokal sebagai lokasi syuting film laga klasik Indonesia.', 'Gratis / Wisata Kampung', '6281234567890', 'Kp. Bebulak, RT.002/RW.001, Marga Mulya, Mauk 15530', -6.0430000, 106.5233000, '/assets/img/wisata-bebulak.jpg', 1);

-- L. ORGANISASI & KEGIATAN RUTIN
INSERT INTO activities (title, slug, category, organization_name, schedule_info, event_date, content, image_url) VALUES
('Aksi Tanam 500 Bibit Mangrove & Bersih Pantai', 'aksi-tanam-mangrove-bersih-pantai', 'kegiatan_rutin', 'Karang Taruna & Mitra Kampus', 'Setiap Minggu ke-4 / Bulan', '2026-11-29', 'Kegiatan gotong royong rutin warga bersama relawan pemuda dan mahasiswa untuk merehabilitasi sabuk hijau mangrove penahan abrasi di pesisir Pantai Madhato sekaligus pembersihan sampah pantai.'),
('Jadwal Posyandu Balita & Lansia Melati 1-6', 'jadwal-posyandu-melati', 'kegiatan_rutin', 'Kader Posyandu & Puskesmas Pembantu', 'Tanggal 10 Setiap Bulan (08.00 WIB)', '2026-12-10', 'Pemeriksaan tumbuh kembang balita, pemberian vitamin A, imunisasi dasar bayi, serta pemeriksaan tekanan darah dan edukasi kesehatan bagi warga lansia di 6 titik Posyandu desa.'),
('Pelatihan Pemasaran Digital UMKM Ibu PKK', 'pelatihan-digital-umkm-pkk', 'organisasi', 'Tim Penggerak PKK Desa Marga Mulya', 'Rutin Kamis Minggu ke-2', '2026-11-19', 'Pertemuan rutin ibu-ibu PKK membahas inovasi produk kerajinan daur ulang plastik, standarisasi kemasan pangan, dan pengunggahan katalog produk ke portal website resmi desa.'),
('Rapat Koordinasi Kelompok Tani & Nelayan Mulya Jaya', 'rakor-kelompok-tani-nelayan', 'organisasi', 'Gapoktan & Nelayan Mulya Jaya', 'Awal Bulan (19.30 WIB)', '2026-12-02', 'Forum musyawarah petani sawah dan pembudidaya tambak terkait jadwal pengairan, penanggulangan hama, pemantauan pasang laut, dan distribusi bantuan bibit.', '/assets/img/kegiatan-tani.jpg');

-- GALERI DESA
INSERT INTO galleries (title, category, media_type, media_url, caption, taken_at) VALUES
('Panorama Sunset Pantai Madhato', 'wisata', 'image', '/assets/img/galeri-pantai.jpg', 'Suasana sore hari di pesisir Pantai Pasir Putih Madhato Desa Marga Mulya.', '2026-10-12'),
('Penanaman Bibit Bakau Pesisir', 'lingkungan', 'image', '/assets/img/galeri-mangrove.jpg', 'Warga dan relawan bergotong royong menanam bibit mangrove untuk mencegah abrasi.', '2026-10-25'),
('Produk Kerajinan Daur Ulang PKK', 'umkm', 'image', '/assets/img/galeri-umkm.jpg', 'Berbagai hasil karya tas daur ulang dan olahan laut dari UMKM lokal warga.', '2026-11-01'),
('Layanan Posyandu Balita Desa', 'kegiatan', 'image', '/assets/img/galeri-posyandu.jpg', 'Kegiatan rutin penimbangan balita dan penyuluhan gizi di Posyandu Melati.', '2026-11-05'),
('Peningkatan Jalan Cor Beton Desa', 'infrastruktur', 'image', '/assets/img/galeri-jalan.jpg', 'Pembangunan betonisasi jalan lingkungan untuk memperlancar akses hasil tambak dan pertanian.', '2026-09-18');

-- CONTOH TIKET ASPIRASI / KONTAK WARGA
INSERT INTO public_messages (ticket_code, sender_name, sender_contact, category, subject, message, status, admin_reply) VALUES
('EQ-2026-001', 'Bapak Suhendra (RT 04/RW 02)', '081398765432', 'infrastruktur', 'Usulan Perbaikan Saluran Drainase Gang Melati', 'Mohon peninjauan saluran air di RT 04 yang mulai dangkal saat pasang laut naik.', 'diproses', 'Terima kasih Pak Suhendra. Tim Kasi Kesra dan RT setempat sudah menjadwalkan kerja bakti pengerukan pada hari Minggu ini.'),
('EQ-2026-002', 'Ibu Ratna (Pelaku UMKM)', '085611223344', 'wisata_umkm', 'Pendaftaran Produk Ikan Asin ke Etalase Desa', 'Saya ingin mendaftarkan produk ikan asin kemasan ke katalog website UMKM desa.', 'selesai', 'Produk sudah diverifikasi oleh operator PKK dan telah tampil di halaman Potensi & UMKM.');