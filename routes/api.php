<?php

declare(strict_types=1);

use App\Http\Controllers\Api\HealthController;

$healthController = new HealthController();

$router->get('/api/v1/health', [$healthController, 'check']);
