<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/app/Config/app.php';

$localCfg = require dirname(__DIR__) . '/app/Config/database.php';

echo "=== SINKRONISASI DATA LOKAL (LARAGON) -> TiDB CLOUD ===\n";
$tidbHost = trim((string) readline("Masukkan Host TiDB Cloud: "));
$tidbPort = trim((string) readline("Masukkan Port TiDB [tekan Enter untuk 4000]: "));
if ($tidbPort === '') $tidbPort = '4000';
$tidbUser = trim((string) readline("Masukkan Username TiDB (dengan prefix, misal xxxx.root): "));
$tidbPass = trim((string) readline("Masukkan Password TiDB: "));
$dbName   = 'ecoquest_marga_mulya';

try {
    $localPdo = new PDO(
        "mysql:host={$localCfg['host']};port={$localCfg['port']};dbname={$localCfg['database']};charset=utf8mb4",
        $localCfg['username'],
        $localCfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
    echo "✔ Terhubung ke MySQL Laragon lokal.\n";

    $caPath = dirname(__DIR__) . '/app/Config/isrgrootx1.pem';
    $tidbPdo = new PDO(
        "mysql:host={$tidbHost};port={$tidbPort};charset=utf8mb4",
        $tidbUser,
        $tidbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_SSL_CA => $caPath,
            PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
            PDO::ATTR_TIMEOUT => 15,
        ]
    );
    echo "✔ Terhubung ke TiDB Cloud (SSL).\n";

    $tidbPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $tidbPdo->exec("USE `{$dbName}`");

    $tables = ['users', 'village_settings', 'land_uses', 'officials', 'facilities', 'statistic_items', 'potentials', 'activities', 'galleries', 'public_messages'];

    foreach ($tables as $tbl) {
        $tidbPdo->exec("DROP TABLE IF EXISTS `{$tbl}`");
    }

    $sql = file_get_contents(__DIR__ . '/migrations/001_init_schema.sql');
    $sql = preg_replace('/^\s*--.*$/m', '', $sql ?: '') ?? '';
    foreach (preg_split('/;\s*(\r?\n|$)/', $sql) as $stmt) {
        $t = trim($stmt);
        if ($t !== '') $tidbPdo->exec($t);
    }
    echo "✔ 10 tabel dengan struktur terbaru berhasil dibuat di TiDB Cloud.\n";

    foreach ($tables as $tbl) {
        $rows = $localPdo->query("SELECT * FROM `{$tbl}`")->fetchAll();
        if (count($rows) > 0) {
            $tidbCols   = $tidbPdo->query("SHOW COLUMNS FROM `{$tbl}`")->fetchAll(PDO::FETCH_COLUMN);
            $localCols  = array_keys($rows[0]);
            $commonCols = array_values(array_intersect($localCols, $tidbCols));

            $colList      = implode('`, `', $commonCols);
            $placeholders = implode(', ', array_fill(0, count($commonCols), '?'));
            $insert       = $tidbPdo->prepare("INSERT INTO `{$tbl}` (`{$colList}`) VALUES ({$placeholders})");

            foreach ($rows as $r) {
                $vals = [];
                foreach ($commonCols as $c) {
                    $vals[] = $r[$c];
                }
                $insert->execute($vals);
            }
        }
        echo "✔ Tabel `{$tbl}`: " . count($rows) . " baris tersalin.\n";
    }

    echo "\n🎉 SELESAI! Seluruh data & skema terbaru sudah berada di TiDB Cloud.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "❌ Gagal sinkronisasi: " . $e->getMessage() . "\n");
    exit(1);
}