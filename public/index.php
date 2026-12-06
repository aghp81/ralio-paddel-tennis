<?php

declare(strict_types=1);

// Let PHP's built-in server serve existing assets directly.
// Without this guard, the front controller would turn CSS/JS/image requests into 404 responses.
if (PHP_SAPI === 'cli-server') {
    $requestedPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $requestedFile = __DIR__ . DIRECTORY_SEPARATOR . ltrim($requestedPath, '/\\');

    if (is_file($requestedFile)) {
        return false;
    }
}

require_once dirname(__DIR__) . '/bootstrap/autoload.php';

use App\Core\Request;
use App\Core\Router;
use App\Core\Config;
use App\Core\Session;

Config::load();
Session::start();
date_default_timezone_set((string)Config::get('APP_TIMEZONE', 'Asia/Tehran'));

$router = new Router();
require dirname(__DIR__) . '/routes/web.php';
require dirname(__DIR__) . '/routes/api.php';

$response = $router->dispatch(Request::capture());
$response->send();
