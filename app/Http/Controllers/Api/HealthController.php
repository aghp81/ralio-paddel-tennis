<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Core\Request;
use App\Core\Response;

final class HealthController
{
    public function check(Request $request, array $parameters = []): Response
    {
        return Response::json([
            'status' => 'ok',
            'service' => 'ralio-api',
            'api_version' => 'v1',
            'timestamp' => gmdate(DATE_ATOM),
        ]);
    }
}
