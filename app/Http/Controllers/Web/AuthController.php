<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Repositories\UserRepository;

final class AuthController
{
    public function __construct(private readonly UserRepository $users = new UserRepository())
    {
    }

    public function showLogin(Request $request, array $parameters = []): Response
    {
        if (Auth::check()) {
            return Response::redirect('/dashboard');
        }

        return Response::html(View::render('auth.login', $this->formData('ورود به Ralio')));
    }

    public function login(Request $request, array $parameters = []): Response
    {
        if (!Csrf::valid($request->input('_token'))) {
            return $this->backWithError('/login', 'درخواست نامعتبر است. لطفاً دوباره تلاش کنید.');
        }

        $login = trim((string)$request->input('login'));
        $password = (string)$request->input('password');
        $errors = [];

        if ($login === '') {
            $errors[] = 'شماره موبایل یا ایمیل را وارد کنید.';
        }

        if ($password === '') {
            $errors[] = 'رمز عبور را وارد کنید.';
        }

        if ($errors !== []) {
            return $this->backWithErrors('/login', $errors, ['login' => $login]);
        }

        $lookup = str_contains($login, '@') ? strtolower($login) : self::normalizePhone($login);
        $user = $this->users->findByLogin($lookup);

        if (!is_array($user) || !password_verify($password, (string)$user['password_hash'])) {
            return $this->backWithErrors('/login', ['اطلاعات ورود صحیح نیست.'], ['login' => $login]);
        }

        if (($user['status'] ?? '') !== 'active') {
            return $this->backWithErrors('/login', ['حساب کاربری شما فعال نیست.'], ['login' => $login]);
        }

        Auth::login($user);

        return Response::redirect('/dashboard');
    }

    public function showRegister(Request $request, array $parameters = []): Response
    {
        if (Auth::check()) {
            return Response::redirect('/dashboard');
        }

        return Response::html(View::render('auth.register', $this->formData('ساخت حساب Ralio')));
    }

    public function register(Request $request, array $parameters = []): Response
    {
        if (!Csrf::valid($request->input('_token'))) {
            return $this->backWithError('/register', 'درخواست نامعتبر است. لطفاً دوباره تلاش کنید.');
        }

        $displayName = trim((string)$request->input('display_name'));
        $phone = self::normalizePhone((string)$request->input('phone'));
        $email = strtolower(trim((string)$request->input('email')));
        $password = (string)$request->input('password');
        $passwordConfirmation = (string)$request->input('password_confirmation');
        $old = compact('displayName', 'phone', 'email');
        $errors = [];

        if (mb_strlen($displayName) < 2 || mb_strlen($displayName) > 80) {
            $errors[] = 'نام نمایشی باید بین ۲ تا ۸۰ کاراکتر باشد.';
        }

        if (!preg_match('/^\+?[0-9]{10,15}$/', $phone)) {
            $errors[] = 'شماره موبایل معتبر وارد کنید.';
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'ایمیل واردشده معتبر نیست.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'رمز عبور باید حداقل ۸ کاراکتر باشد.';
        }

        if ($password !== $passwordConfirmation) {
            $errors[] = 'تکرار رمز عبور با رمز عبور یکسان نیست.';
        }

        if ($errors === [] && $this->users->findByPhone($phone) !== null) {
            $errors[] = 'این شماره موبایل قبلاً ثبت شده است.';
        }

        if ($errors === [] && $email !== '' && $this->users->findByEmail($email) !== null) {
            $errors[] = 'این ایمیل قبلاً ثبت شده است.';
        }

        if ($errors !== []) {
            return $this->backWithErrors('/register', $errors, $old);
        }

        $user = $this->users->create($phone, $email !== '' ? $email : null, $displayName, password_hash($password, PASSWORD_DEFAULT));
        Auth::login($user);

        return Response::redirect('/dashboard');
    }

    public function logout(Request $request, array $parameters = []): Response
    {
        if (Csrf::valid($request->input('_token'))) {
            Auth::logout();
        }

        return Response::redirect('/');
    }

    private function formData(string $pageTitle): array
    {
        return [
            'pageTitle' => $pageTitle,
            'errors' => Session::pullFlash('auth_errors', []),
            'old' => Session::pullFlash('auth_old', []),
        ];
    }

    private function backWithError(string $path, string $error): Response
    {
        return $this->backWithErrors($path, [$error]);
    }

    private function backWithErrors(string $path, array $errors, array $old = []): Response
    {
        Session::flash('auth_errors', $errors);
        Session::flash('auth_old', $old);

        return Response::redirect($path);
    }

    private static function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9+]/', '', $phone) ?: '';

        if (str_starts_with($phone, '0098')) {
            return '+' . substr($phone, 2);
        }

        if (str_starts_with($phone, '09')) {
            return '+98' . substr($phone, 1);
        }

        return $phone;
    }
}
