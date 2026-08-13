<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class ContentRepository
{
    public function __construct(
        private readonly PDO $pdo
    ) {}

    public function findPublished(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                slug,
                title,
                description_text,
                youtube_video_id
             FROM kits
             WHERE status = :status
             ORDER BY created_at DESC'
        );

        $stmt->execute([
            'status' => 'published',
        ]);

        return $stmt->fetchAll();
    }
    public function findBySlug(string $slug): ?array
{
    $stmt = $this->pdo->prepare(
        'SELECT
            id,
            slug,
            title,
            description_text,
            youtube_video_id
         FROM kits
         WHERE slug = :slug
           AND status = :status
         LIMIT 1'
    );

    $stmt->execute([
        'slug' => $slug,
        'status' => 'published',
    ]);

    $kit = $stmt->fetch();

    return $kit ?: null;
}
}