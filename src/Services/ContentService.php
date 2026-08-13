<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ContentRepository;
use App\Repositories\UserKitProgressRepository;

final class ContentService
{
    public function __construct(
        private readonly ContentRepository $contentRepository,
        private readonly UserKitProgressRepository $progressRepository
    ) {}

    public function getHomeContent(int $userId): array
    {
        return [
            'kits' => $this->contentRepository->findPublished(),

            'last_accessed_kit' =>
                $this->progressRepository->findLastAccessedKit($userId),
        ];
    }
 
        public function startKit(
    int $userId,
    string $slug
): ?array {
    $kit = $this->contentRepository->findBySlug($slug);

    if (!$kit) {
        return null;
    }

    $this->progressRepository->startKit(
        $userId,
        (int) $kit['id']
    );

    unset($kit['id']);

    return $kit;
}
    
}