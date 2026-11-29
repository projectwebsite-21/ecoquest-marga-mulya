<?php

declare(strict_types=1);

use App\Controllers\Admin\ActivityController as AdminActivityController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Controllers\Admin\MessageController as AdminMessageController;
use App\Controllers\Admin\OfficialController as AdminOfficialController;
use App\Controllers\Admin\PotentialController as AdminPotentialController;
use App\Controllers\Admin\SettingController as AdminSettingController;
use App\Controllers\Admin\StatisticController as AdminStatisticController;
use App\Controllers\Api\ChartDataController;
use App\Controllers\Api\ChatbotController;
use App\Controllers\Public\ActivityController;
use App\Controllers\Public\ContactController;
use App\Controllers\Public\GalleryController;
use App\Controllers\Public\HomeController;
use App\Controllers\Public\InformationController;
use App\Controllers\Public\PotentialController;
use App\Controllers\Public\ProfileController;
use App\Core\Database;
use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;

return static function (Router $router): void {
    $router->get('/health', static function (): void {
        $dbConnected = Database::ping();
        http_response_code($dbConnected ? 200 : 503);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status' => $dbConnected ? 'ok' : 'degraded',
            'php_version' => PHP_VERSION,
            'database_connected' => $dbConnected,
            'environment' => app_env('APP_ENV', 'production'),
        ], JSON_UNESCAPED_UNICODE);
    });

    // 7 Halaman Publik
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/profil-desa', [ProfileController::class, 'index']);
    $router->get('/informasi-desa', [InformationController::class, 'index']);
    $router->get('/potensi-desa', [PotentialController::class, 'index']);
    $router->get('/kegiatan', [ActivityController::class, 'index']);
    $router->get('/galeri', [GalleryController::class, 'index']);
    $router->get('/kontak', [ContactController::class, 'index']);
    $router->post('/kontak', [ContactController::class, 'store'], [CsrfMiddleware::class]);

    // API JSON
    $router->get('/api/charts', [ChartDataController::class, 'index']);
    $router->post('/api/chatbot', [ChatbotController::class, 'ask']);

    // Login / Logout CMS
    $router->get('/admin/login', [AuthController::class, 'showLogin']);
    $router->post('/admin/login', [AuthController::class, 'login'], [CsrfMiddleware::class]);
    $router->post('/admin/logout', [AuthController::class, 'logout'], [AuthMiddleware::class, CsrfMiddleware::class]);

    // Panel CMS Admin
    $router->get('/admin', [DashboardController::class, 'index'], [AuthMiddleware::class]);
    $router->get('/admin/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);
    $router->get('/admin/guide', [DashboardController::class, 'guide'], [AuthMiddleware::class]);

    $router->get('/admin/settings', [AdminSettingController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/settings/update', [AdminSettingController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/settings/land-use', [AdminSettingController::class, 'storeLandUse'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/settings/land-use/delete', [AdminSettingController::class, 'deleteLandUse'], [AuthMiddleware::class, CsrfMiddleware::class]);

    $router->get('/admin/officials', [AdminOfficialController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/officials/store', [AdminOfficialController::class, 'storeOfficial'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/officials/delete', [AdminOfficialController::class, 'deleteOfficial'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/facilities/store', [AdminOfficialController::class, 'storeFacility'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/facilities/delete', [AdminOfficialController::class, 'deleteFacility'], [AuthMiddleware::class, CsrfMiddleware::class]);

    $router->get('/admin/statistics', [AdminStatisticController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/statistics/store', [AdminStatisticController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/statistics/update', [AdminStatisticController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/statistics/delete', [AdminStatisticController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

    $router->get('/admin/potentials', [AdminPotentialController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/potentials/store', [AdminPotentialController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/potentials/update', [AdminPotentialController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/potentials/delete', [AdminPotentialController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

    $router->get('/admin/activities', [AdminActivityController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/activities/store', [AdminActivityController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/activities/delete', [AdminActivityController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

    $router->get('/admin/galleries', [AdminGalleryController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/galleries/store', [AdminGalleryController::class, 'store'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/galleries/delete', [AdminGalleryController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);

    // Pesan & Persetujuan Usulan Data Warga
    $router->get('/admin/messages', [AdminMessageController::class, 'index'], [AuthMiddleware::class]);
    $router->post('/admin/messages/reply', [AdminMessageController::class, 'reply'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/messages/approve', [AdminMessageController::class, 'approveData'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/messages/reject', [AdminMessageController::class, 'rejectData'], [AuthMiddleware::class, CsrfMiddleware::class]);

    $router->post('/admin/password', [DashboardController::class, 'changePassword'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->get('/admin/messages/export', [AdminMessageController::class, 'exportCsv'], [AuthMiddleware::class]);
    $router->get('/admin/statistics/export', [AdminStatisticController::class, 'exportCsv'], [AuthMiddleware::class]);

    $router->post('/admin/settings/land-use/update', [AdminSettingController::class, 'updateLandUse'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/officials/update', [AdminOfficialController::class, 'updateOfficial'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/facilities/update', [AdminOfficialController::class, 'updateFacility'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/activities/update', [AdminActivityController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/galleries/update', [AdminGalleryController::class, 'update'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/messages/delete', [AdminMessageController::class, 'delete'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/users/store', [DashboardController::class, 'storeUser'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/users/update', [DashboardController::class, 'updateUser'], [AuthMiddleware::class, CsrfMiddleware::class]);
    $router->post('/admin/users/delete', [DashboardController::class, 'deleteUser'], [AuthMiddleware::class, CsrfMiddleware::class]);
};