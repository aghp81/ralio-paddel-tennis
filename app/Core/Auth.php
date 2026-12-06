<?php

declare(strict_types=1);

namespace App\Core;

final class Auth
{
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        Session::put('auth_user_id', $user['id']);
    }

    public static function logout(): void
    {
        Session::forget('auth_user_id');
        session_regenerate_id(true);
    }

    public static function check(): bool
    {
        return is_string(Session::get('auth_user_id')) && Session::get('auth_user_id') !== '';
    }

    public static function id(): ?string
    {
        $id = Session::get('auth_user_id');

        return is_string($id) && $id !== '' ? $id : null;
    }
}
