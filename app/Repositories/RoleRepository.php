<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class RoleRepository
{
    /** Return the roles assigned to a user for display and authorization decisions. */
    public function forUser(string $userId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT r.code, r.title
             FROM roles r
             INNER JOIN user_roles ur ON ur.role_id = r.id
             WHERE ur.user_id = :user_id
             ORDER BY r.code',
        );
        $statement->execute(['user_id' => $userId]);
        $roles = $statement->fetchAll();

        return is_array($roles) ? $roles : [];
    }

    /** Return distinct permissions inherited through all assigned roles. */
    public function permissionsForUser(string $userId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT DISTINCT p.code
             FROM permissions p
             INNER JOIN role_permissions rp ON rp.permission_id = p.id
             INNER JOIN user_roles ur ON ur.role_id = rp.role_id
             WHERE ur.user_id = :user_id',
        );
        $statement->execute(['user_id' => $userId]);
        $permissions = $statement->fetchAll();

        return array_map(static fn (array $permission): string => (string)$permission['code'], $permissions ?: []);
    }
}
