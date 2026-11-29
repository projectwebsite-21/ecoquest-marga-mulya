<?php
use App\Core\Security;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= Security::e($pageTitle ?? 'EcoQuest Desa Marga Mulya') ?></title>
        <meta name="description" content="Portal resmi informasi pemerintahan, statistik Kemendes PDTT, peta satelit, ekowisata pesisir, dan UMKM lokal Desa Marga Mulya, Kec. Mauk, Kab. Tangerang.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= Security::e($pageTitle ?? 'EcoQuest Desa Marga Mulya') ?>">
    <meta property="og:description" content="Portal Digital Resmi Desa Marga Mulya — Transparansi Data, Ekowisata Pesisir, UMKM Lokal & Layanan Aspirasi Warga.">
    <meta property="og:image" content="/assets/img/galeri-pantai.jpg">
    <link rel="icon" href="/assets/img/logo-desa.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">
    <?php require dirname(__DIR__) . '/components/accessibility_bar.php'; ?>
    <?php require dirname(__DIR__) . '/components/navbar.php'; ?>

    <main class="relative flex-1 w-full">
        <?= $content ?>
    </main>

    <?php require dirname(__DIR__) . '/components/footer.php'; ?>
    <?php require dirname(__DIR__) . '/components/chatbot_widget.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="/assets/js/main.js"></script>
    <script src="/assets/js/clock-weather.js"></script>
    <script src="/assets/js/i18n.js"></script>
    <script src="/assets/js/input-clear.js"></script>
    <script src="/assets/js/motion-bg.js"></script>
    <script src="/assets/js/charts.js"></script>
    <script src="/assets/js/map.js"></script>
    <script src="/assets/js/chatbot.js"></script>
</body>
</html>