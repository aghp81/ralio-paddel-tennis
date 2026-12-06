<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;

final class HomeController
{
    public function index(Request $request, array $parameters = []): Response
    {
        return Response::html(View::render('home', [
            'pageTitle' => 'Ralio | پدل و تنیس',
        ]));
    }
}
