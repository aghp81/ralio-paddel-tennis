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

    public static function hasRole(string $role): bool
    {
        $userId = self::id();

        if ($userId === null) {
            return false;
        }

        $statement = Database::connection()->prepare(
            'SELECT 1
             FROM user_roles ur
             INNER JOIN roles r ON r.id = ur.role_id
             WHERE ur.user_id = :user_id AND r.code = :role
             LIMIT 1',
        );
        $statement->execute(['user_id' => $userId, 'role' => $role]);

        return $statement->fetchColumn() !== false;
    }

    public static function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $role) {
            if (self::hasRole((string)$role)) {
                return true;
            }
        }

        return false;
    }

    public static function hasPermission(string $permission): bool
    {
        $userId = self::id();

        if ($userId === null) {
            return false;
        }

        $statement = Database::connection()->prepare(
            'SELECT 1
             FROM permissions p
             INNER JOIN role_permissions rp ON rp.permission_id = p.id
             INNER JOIN user_roles ur ON ur.role_id = rp.role_id
             WHERE ur.user_id = :user_id AND p.code = :permission
             LIMIT 1',
        );
        $statement->execute(['user_id' => $userId, 'permission' => $permission]);

        return $statement->fetchColumn() !== false;
    }
}
