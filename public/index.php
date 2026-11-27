<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';
$appConfig = require_once dirname(__DIR__) . '/app/Config/app.php';

use App\Core\Router;
use App\Core\Session;

if ($appConfig['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// Mulai signed-cookie session sebelum ada output HTML
Session::start();

$router = new Router();
$registerRoutes = require dirname(__DIR__) . '/routes/web.php';
$registerRoutes($router);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    $_SERVER['REQUEST_URI'] ?? '/'
);