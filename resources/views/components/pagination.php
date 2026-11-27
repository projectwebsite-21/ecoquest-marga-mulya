<?php
use App\Core\Security;

$currentPage = max(1, (int) ($currentPage ?? 1));
$totalPages  = max(1, (int) ($totalPages ?? 1));
$baseQuery   = $baseQuery ?? [];

if ($totalPages <= 1) {
    return;
}

$buildUrl = static function (int $page) use ($baseQuery): string {
    $params = array_merge($baseQuery, ['page' => $page]);
    return '?' . http_build_query($params);
};
?>
<nav class="flex flex-wrap items-center justify-center gap-2 pt-6" aria-label="Navigasi Halaman">
    <?php if ($currentPage > 1): ?>
        <a href="<?= Security::e($buildUrl($currentPage - 1)) ?>" class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50">
            &laquo; Sebelumnya
        </a>
    <?php endif; ?>

    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <a href="<?= Security::e($buildUrl($p)) ?>" class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold transition <?= $p === $currentPage ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50' ?>">
            <?= $p ?>
        </a>
    <?php endfor; ?>

    <?php if ($currentPage < $totalPages): ?>
        <a href="<?= Security::e($buildUrl($currentPage + 1)) ?>" class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-emerald-50">
            Berikutnya &raquo;
        </a>
    <?php endif; ?>
</nav>