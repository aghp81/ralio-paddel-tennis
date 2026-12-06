<?php

declare(strict_types=1);

use App\Http\Controllers\Web\HomeController;

$homeController = new HomeController();

$router->get('/', [$homeController, 'index']);
