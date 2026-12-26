<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;

final class DashboardController
{
    public function __construct(
        private readonly UserRepository $users = new UserRepository(),
        private readonly RoleRepository $roles = new RoleRepository(),
    )
    {
    }

    public function index(Request $request, array $parameters = []): Response
    {
        if (!Auth::check()) {
            return Response::redirect('/login');
        }

        $user = Auth::id() !== null ? $this->users->findById((string)Auth::id()) : null;

        if ($user === null) {
            Auth::logout();
            return Response::redirect('/login');
        }

        return Response::html(View::render('dashboard', [
            'pageTitle' => 'داشبورد | Ralio',
            'user' => $user,
            'roles' => $this->roles->forUser((string)Auth::id()),
        ]));
    }
}
