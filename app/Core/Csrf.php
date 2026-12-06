<?php

declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function valid(?string $token): bool
    {
        $sessionToken = Session::get('_csrf_token', '');

        return is_string($token)
            && is_string($sessionToken)
            && $token !== ''
            && hash_equals($sessionToken, $token);
    }
}
