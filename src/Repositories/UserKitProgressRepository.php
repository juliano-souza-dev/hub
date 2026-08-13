<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class UserKitProgressRepository
{
    public function __construct(
        private readonly PDO $pdo
    ) {}

    public function findLastAccessedKit(int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                k.slug,
                k.title,
                k.description_text,
                k.youtube_video_id,
                ukp.last_accessed_at
             FROM user_kit_progress ukp
             INNER JOIN kits k ON k.id = ukp.kit_id
             WHERE ukp.user_id = :user_id
             AND k.status = :status
             ORDER BY ukp.last_accessed_at DESC
             LIMIT 1'
        );

        $stmt->execute([
            'user_id' => $userId,
            'status' => 'published',
        ]);

        return $stmt->fetch() ?: null;
    }
    public function startKit(
    int $userId,
    int $kitId
): void {
    error_log(
        "SALVANDO PROGRESSO: user={$userId} kit={$kitId}"
    );

    $stmt = $this->pdo->prepare(
        'INSERT INTO user_kit_progress (
            user_id,
            kit_id,
            last_accessed_at
        )
        VALUES (
            :user_id,
            :kit_id,
            NOW()
        )
        ON DUPLICATE KEY UPDATE
            last_accessed_at = NOW()'
    );

    $stmt->execute([
        'user_id' => $userId,
        'kit_id' => $kitId,
    ]);

    error_log(
        'ROWS AFFECTED: ' .
        $stmt->rowCount()
    );
}
}