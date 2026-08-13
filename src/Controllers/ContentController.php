<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Http\JsonResponse;
use App\Services\ContentService;

final class ContentController
{
    public function __construct(
        private readonly ContentService $service
    ) {}

    public function index(): void
    {
        $userId = (int) ($_GET['user_id'] ?? 1);

        $data = $this->service->getHomeContent($userId);

        JsonResponse::success($data);
    }
    public function start(): void
{
    $body = json_decode(
        file_get_contents('php://input'),
        true
    ) ?? [];

    $userId = (int) ($body['user_id'] ?? 1);
    $slug = trim($body['slug'] ?? '');

    if ($slug === '') {
        JsonResponse::error(
            'Slug is required',
            422
        );

        return;
    }

    $kit = $this->service->startKit(
        $userId,
        $slug
    );

    if (!$kit) {
        JsonResponse::error(
            'Kit not found',
            404
        );

        return;
    }

    JsonResponse::success($kit);
}

}