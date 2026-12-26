<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;

final class ProfileController
{
    public function __construct(
        private readonly UserRepository $users = new UserRepository(),
        private readonly RoleRepository $roles = new RoleRepository(),
    ) {
    }

    public function show(Request $request, array $parameters = []): Response
    {
        $userId = Auth::id();

        if ($userId === null) {
            return Response::redirect('/login');
        }

        $user = $this->users->findById($userId);

        if ($user === null) {
            Auth::logout();
            return Response::redirect('/login');
        }

        return Response::html(View::render('profile', [
            'pageTitle' => 'پروفایل من | Ralio',
            'user' => $user,
            'roles' => $this->roles->forUser($userId),
            'cities' => $this->users->activeCities(),
            'success' => Session::pullFlash('profile_success'),
            'errors' => Session::pullFlash('profile_errors', []),
        ]));
    }

    public function update(Request $request, array $parameters = []): Response
    {
        $userId = Auth::id();

        if ($userId === null) {
            return Response::redirect('/login');
        }

        if (!Csrf::valid($request->input('_token'))) {
            Session::flash('profile_errors', ['درخواست نامعتبر است.']);
            return Response::redirect('/profile');
        }

        $displayName = trim((string)$request->input('display_name'));
        $bio = trim((string)$request->input('bio'));
        $cityId = trim((string)$request->input('city_id'));
        $errors = [];

        if (mb_strlen($displayName) < 2 || mb_strlen($displayName) > 80) {
            $errors[] = 'نام نمایشی باید بین ۲ تا ۸۰ کاراکتر باشد.';
        }

        if (mb_strlen($bio) > 1000) {
            $errors[] = 'درباره من نمی‌تواند بیشتر از ۱۰۰۰ کاراکتر باشد.';
        }

        if ($cityId !== '' && !$this->users->cityExists($cityId)) {
            $errors[] = 'شهر انتخاب‌شده معتبر نیست.';
        }

        if ($errors !== []) {
            Session::flash('profile_errors', $errors);
            return Response::redirect('/profile');
        }

        // Keep the public profile update separate from role-specific profile data.
        // Coach, club and organizer forms will update their own tables later.
        $this->users->updateProfile($userId, $displayName, $bio !== '' ? $bio : null, $cityId !== '' ? $cityId : null);
        Session::flash('profile_success', 'پروفایل شما با موفقیت به‌روزرسانی شد.');

        return Response::redirect('/profile');
    }
}
