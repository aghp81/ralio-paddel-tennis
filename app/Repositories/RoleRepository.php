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

    /** Return the complete role catalog used by the admin role-management screen. */
    public function allRoles(): array
    {
        $roles = Database::connection()->query(
            'SELECT id, code, title FROM roles ORDER BY title',
        )->fetchAll();

        return is_array($roles) ? $roles : [];
    }

    /** Return user totals grouped by role for the admin reports. */
    public function userCounts(): array
    {
        $rows = Database::connection()->query(
            'SELECT r.code, r.title, COUNT(ur.user_id) AS total
             FROM roles r
             LEFT JOIN user_roles ur ON ur.role_id = r.id
             GROUP BY r.id, r.code, r.title
             ORDER BY r.title',
        )->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    /** Replace a user's role set in one transaction so stale roles cannot remain. */
    public function replaceUserRoles(string $userId, array $roleCodes): void
    {
        $connection = Database::connection();
        $connection->beginTransaction();

        try {
            $delete = $connection->prepare('DELETE FROM user_roles WHERE user_id = :user_id');
            $delete->execute(['user_id' => $userId]);

            $findRole = $connection->prepare('SELECT id FROM roles WHERE code = :code LIMIT 1');
            $insert = $connection->prepare('INSERT INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)');

            foreach (array_unique($roleCodes) as $roleCode) {
                $findRole->execute(['code' => $roleCode]);
                $roleId = $findRole->fetchColumn();

                if (is_string($roleId) && $roleId !== '') {
                    $insert->execute(['user_id' => $userId, 'role_id' => $roleId]);
                }
            }

            $connection->commit();
        } catch (\Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }

            throw $exception;
        }
    }
}
