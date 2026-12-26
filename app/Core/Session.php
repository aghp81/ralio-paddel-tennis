<?php

declare(strict_types=1);

namespace App\Core;

final class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $sessionPath = dirname(__DIR__, 2) . '/storage/sessions';

        if (!is_dir($sessionPath)) {
            mkdir($sessionPath, 0700, true);
        }

        if (is_dir($sessionPath) && is_writable($sessionPath)) {
            session_save_path($sessionPath);
        }

        session_name('ralio_session');
        session_set_cookie_params([
            'httponly' => true,
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function pull(string $key, mixed $default = null): mixed
    {
        $value = self::get($key, $default);
        self::forget($key);

        return $value;
    }

    public static function flash(string $key, mixed $value): void
    {
        self::put('_flash_' . $key, $value);
    }

    public static function pullFlash(string $key, mixed $default = null): mixed
    {
        return self::pull('_flash_' . $key, $default);
    }

    public static function csrfToken(): string
    {
        $token = self::get('_csrf_token');

        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            self::put('_csrf_token', $token);
        }

        return $token;
    }
}
