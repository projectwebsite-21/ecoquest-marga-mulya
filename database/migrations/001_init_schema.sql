CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('superadmin', 'operator') NOT NULL DEFAULT 'operator',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS village_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    key_name VARCHAR(80) NOT NULL UNIQUE,
    label VARCHAR(120) NOT NULL,
    value_text TEXT NOT NULL,
    group_name VARCHAR(50) NOT NULL DEFAULT 'umum',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS land_uses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(120) NOT NULL,
    area_hectares DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    year SMALLINT UNSIGNED NOT NULL DEFAULT 2026,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS officials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    position VARCHAR(120) NOT NULL,
    level ENUM('desa', 'kecamatan') NOT NULL DEFAULT 'desa',
    gender ENUM('L', 'P') NOT NULL DEFAULT 'L',
    education VARCHAR(60) NOT NULL DEFAULT 'SLTA',
    status VARCHAR(60) NOT NULL DEFAULT 'Aktif',
    photo_url VARCHAR(255) DEFAULT '/assets/img/avatar-default.svg',
    display_order INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS facilities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category ENUM('pemerintahan', 'keamanan', 'ibadah', 'pendidikan', 'kesehatan', 'ekonomi') NOT NULL,
    sub_type VARCHAR(100) NOT NULL,
    name VARCHAR(150) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    condition_note VARCHAR(255) DEFAULT 'Baik',
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS statistic_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    domain ENUM('pemerintahan', 'kependudukan', 'agama', 'pendidikan', 'kesehatan', 'pertanian', 'peternakan', 'ekonomi', 'infrastruktur', 'indeks_desa', 'masalah_desa') NOT NULL,
    sub_group VARCHAR(120) NOT NULL,
    label VARCHAR(150) NOT NULL,
    value_number DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    unit VARCHAR(50) NOT NULL DEFAULT 'Orang',
    year SMALLINT UNSIGNED NOT NULL DEFAULT 2026,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS potentials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    type ENUM('wisata', 'budaya', 'umkm') NOT NULL,
    title VARCHAR(160) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    price_info VARCHAR(100) DEFAULT '-',
    contact_wa VARCHAR(30) DEFAULT '',
    address_location VARCHAR(200) DEFAULT 'Desa Marga Mulya',
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    image_url VARCHAR(255) DEFAULT '/assets/img/placeholder.svg',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    category ENUM('berita', 'kegiatan_rutin', 'organisasi') NOT NULL DEFAULT 'berita',
    organization_name VARCHAR(120) DEFAULT 'Pemerintah Desa',
    schedule_info VARCHAR(150) DEFAULT '-',
    event_date DATE NULL,
    content TEXT NOT NULL,
    image_url VARCHAR(255) DEFAULT '/assets/img/placeholder.svg',
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS galleries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category ENUM('wisata', 'budaya', 'umkm', 'lingkungan', 'kegiatan', 'infrastruktur') NOT NULL DEFAULT 'kegiatan',
    media_type ENUM('image', 'video') NOT NULL DEFAULT 'image',
    media_url VARCHAR(255) NOT NULL,
    caption TEXT NULL,
    taken_at DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS public_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ticket_code VARCHAR(30) NOT NULL UNIQUE,
    sender_name VARCHAR(120) NOT NULL,
    sender_contact VARCHAR(100) NOT NULL,
    category ENUM('layanan_umum', 'infrastruktur', 'wisata_umkm', 'lingkungan', 'saran', 'usulan_data') NOT NULL DEFAULT 'layanan_umum',
    target_statistic_id INT UNSIGNED NULL,
    proposed_value DECIMAL(12,2) NULL,
    approval_status ENUM('none', 'pending', 'approved', 'rejected') NOT NULL DEFAULT 'none',
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    evidence_image MEDIUMTEXT NULL,
    status ENUM('baru', 'diproses', 'selesai') NOT NULL DEFAULT 'baru',
    admin_reply TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;