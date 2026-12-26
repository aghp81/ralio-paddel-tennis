<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class UserRepository
{
    public function findByLogin(string $login): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT u.*, p.display_name
             FROM users u
             LEFT JOIN user_profiles p ON p.user_id = u.id
             WHERE u.phone = :phone OR u.email = :email
             LIMIT 1',
        );
        $statement->execute(['phone' => $login, 'email' => $login]);
        $user = $statement->fetch();

        return is_array($user) ? $user : null;
    }

    public function findByPhone(string $phone): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM users WHERE phone = :phone LIMIT 1');
        $statement->execute(['phone' => $phone]);
        $user = $statement->fetch();

        return is_array($user) ? $user : null;
    }

    public function findByEmail(string $email): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return is_array($user) ? $user : null;
    }

    public function findById(string $id): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT u.id, u.phone, u.email, u.status, u.created_at,
                    p.display_name, p.bio, p.city_id, c.name_fa AS city_name
             FROM users u
             LEFT JOIN user_profiles p ON p.user_id = u.id
             LEFT JOIN cities c ON c.id = p.city_id
             WHERE u.id = :id
             LIMIT 1',
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return is_array($user) ? $user : null;
    }

    public function create(string $phone, ?string $email, string $displayName, string $passwordHash): array
    {
        $connection = Database::connection();
        $userId = self::uuid();

        // User, public profile, player profile and initial role must be created atomically.
        // If any insert fails, the transaction prevents a partially-created account.
        $connection->beginTransaction();

        try {
            $userStatement = $connection->prepare(
                'INSERT INTO users (id, phone, email, password_hash, status)
                 VALUES (:id, :phone, :email, :password_hash, :status)',
            );
            $userStatement->execute([
                'id' => $userId,
                'phone' => $phone,
                'email' => $email !== '' ? $email : null,
                'password_hash' => $passwordHash,
                'status' => 'active',
            ]);

            $profileStatement = $connection->prepare(
                'INSERT INTO user_profiles (user_id, display_name)
                 VALUES (:user_id, :display_name)',
            );
            $profileStatement->execute([
                'user_id' => $userId,
                'display_name' => $displayName,
            ]);

            // Every new account starts as a player. Privileged roles are assigned later
            // through an admin flow and are never accepted from public registration.
            $playerProfileStatement = $connection->prepare(
                'INSERT INTO player_profiles (user_id) VALUES (:user_id)',
            );
            $playerProfileStatement->execute(['user_id' => $userId]);

            $roleStatement = $connection->prepare('SELECT id FROM roles WHERE code = :code LIMIT 1');
            $roleStatement->execute(['code' => 'player']);
            $roleId = $roleStatement->fetchColumn();

            if (is_string($roleId) && $roleId !== '') {
                $userRoleStatement = $connection->prepare(
                    'INSERT INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)',
                );
                $userRoleStatement->execute(['user_id' => $userId, 'role_id' => $roleId]);
            }

            $connection->commit();

            return [
                'id' => $userId,
                'phone' => $phone,
                'email' => $email,
                'display_name' => $displayName,
                'status' => 'active',
            ];
        } catch (\Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }

            throw $exception;
        }
    }

    public function updateProfile(string $userId, string $displayName, ?string $bio, ?string $cityId): void
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO user_profiles (user_id, display_name, bio, city_id)
             VALUES (:user_id, :display_name, :bio, :city_id)
             ON DUPLICATE KEY UPDATE
                display_name = VALUES(display_name),
                bio = VALUES(bio),
                city_id = VALUES(city_id)',
        );
        $statement->execute([
            'user_id' => $userId,
            'display_name' => $displayName,
            'bio' => $bio,
            'city_id' => $cityId,
        ]);
    }

    public function activeCities(): array
    {
        $statement = Database::connection()->query(
            'SELECT id, name_fa FROM cities WHERE is_active = 1 ORDER BY name_fa',
        );
        $cities = $statement->fetchAll();

        return is_array($cities) ? $cities : [];
    }

    public function cityExists(string $cityId): bool
    {
        $statement = Database::connection()->prepare(
            'SELECT 1 FROM cities WHERE id = :id AND is_active = 1 LIMIT 1',
        );
        $statement->execute(['id' => $cityId]);

        return $statement->fetchColumn() !== false;
    }

    /** Return users and their roles for the protected admin user-management page. */
    public function adminList(): array
    {
        $rows = Database::connection()->query(
            'SELECT u.id, u.phone, u.email, u.status, u.created_at,
                    p.display_name,
                    GROUP_CONCAT(r.code ORDER BY r.code SEPARATOR ",") AS role_codes,
                    GROUP_CONCAT(r.title ORDER BY r.title SEPARATOR "، ") AS role_titles
             FROM users u
             LEFT JOIN user_profiles p ON p.user_id = u.id
             LEFT JOIN user_roles ur ON ur.user_id = u.id
             LEFT JOIN roles r ON r.id = ur.role_id
             GROUP BY u.id, u.phone, u.email, u.status, u.created_at, p.display_name
             ORDER BY u.created_at DESC',
        )->fetchAll();

        return is_array($rows) ? $rows : [];
    }

    public function countAll(): int
    {
        return (int)Database::connection()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public function countByStatus(string $status): int
    {
        $statement = Database::connection()->prepare('SELECT COUNT(*) FROM users WHERE status = :status');
        $statement->execute(['status' => $status]);

        return (int)$statement->fetchColumn();
    }

    public function countPendingCoaches(): int
    {
        return (int)Database::connection()->query(
            "SELECT COUNT(*) FROM coach_profiles WHERE verification_status = 'pending'",
        )->fetchColumn();
    }

    public function countPendingClubs(): int
    {
        return (int)Database::connection()->query(
            "SELECT COUNT(*) FROM clubs WHERE status = 'pending'",
        )->fetchColumn();
    }

    private static function uuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
