<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/app/Config/app.php';

$dbConfig = require dirname(__DIR__) . '/app/Config/database.php';

echo "Memulai setup database '{$dbConfig['database']}'...\n";

try {
    // 1. Koneksi tanpa memilih DB terlebih dahulu untuk membuat DB jika belum ada
    $dsnServer = sprintf(
        'mysql:host=%s;port=%d;charset=%s',
        $dbConfig['host'],
        $dbConfig['port'],
        $dbConfig['charset']
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ];
    if ($dbConfig['ssl'] === true) {
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
    }

    $pdo = new PDO($dsnServer, $dbConfig['username'], $dbConfig['password'], $options);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbConfig['database']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbConfig['database']}`");
    echo "✔ Database '{$dbConfig['database']}' siap.\n";

    // Helper menjalankan multi-statement SQL dengan aman
    $runSqlFile = static function (PDO $pdo, string $path): void {
        $sql = file_get_contents($path);
        if ($sql === false) {
            throw new RuntimeException("Gagal membaca file: $path");
        }
        // Hapus komentar baris --
        $sql = preg_replace('/^\s*--.*$/m', '', $sql) ?? $sql;
        $statements = preg_split('/;\s*(\r?\n|$)/', $sql);
        foreach ($statements as $stmt) {
            $trimmed = trim($stmt);
            if ($trimmed !== '') {
                $pdo->exec($trimmed);
            }
        }
    };

    // 2. Jalankan migrasi tabel
    $runSqlFile($pdo, __DIR__ . '/migrations/001_init_schema.sql');
    echo "✔ Migrasi 10 tabel berhasil dijalankan.\n";

    // 3. Jalankan seeder hanya jika data statistik masih kosong (anti-duplikat)
    $count = (int) $pdo->query("SELECT COUNT(*) FROM statistic_items")->fetchColumn();
    if ($count === 0) {
        $runSqlFile($pdo, __DIR__ . '/seeders/002_dummy_marga_mulya.sql');
        echo "✔ Dummy data Desa Marga Mulya (A-M) berhasil dimasukkan.\n";
    } else {
        echo "ℹ Data dummy sudah ada ($count baris statistik), seeding dilewati.\n";
    }

    // 4. Buat akun Admin CMS default jika belum ada
    $adminEmail = 'admin@margamulya.desa.id';
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$adminEmail]);

    if ((int) $stmt->fetchColumn() === 0) {
        $hash = password_hash('AdminMargaMulya2026!', PASSWORD_BCRYPT);
        $insert = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $insert->execute(['Admin Desa Marga Mulya', $adminEmail, $hash, 'superadmin']);
        echo "✔ Akun Admin CMS dibuat:\n";
        echo "  Email   : $adminEmail\n";
        echo "  Password: AdminMargaMulya2026!\n";
    } else {
        echo "ℹ Akun Admin CMS ($adminEmail) sudah tersedia.\n";
    }

    echo "\n🎉 Setup Tahap 2 selesai! Sekarang jalankan server dan cek /health.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "❌ Error setup database: " . $e->getMessage() . "\n");
    exit(1);
}