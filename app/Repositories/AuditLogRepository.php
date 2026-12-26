<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class AuditLogRepository
{
    public function record(
        ?string $actorUserId,
        string $action,
        string $entityType,
        ?string $entityId,
        array $metadata = [],
    ): void {
        $statement = Database::connection()->prepare(
            'INSERT INTO audit_logs
                (actor_user_id, action, entity_type, entity_id, metadata, ip_address, user_agent)
             VALUES (:actor_user_id, :action, :entity_type, :entity_id, :metadata, :ip_address, :user_agent)',
        );
        $statement->execute([
            'actor_user_id' => $actorUserId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'metadata' => $metadata === [] ? null : json_encode($metadata, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? substr((string)$_SERVER['HTTP_USER_AGENT'], 0, 500) : null,
        ]);
    }
}
