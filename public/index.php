<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap/autoload.php';

use App\Core\Request;
use App\Core\Router;

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Tehran');

$router = new Router();
require dirname(__DIR__) . '/routes/web.php';
require dirname(__DIR__) . '/routes/api.php';

$response = $router->dispatch(Request::capture());
$response->send();
