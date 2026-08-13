<?php
declare(strict_types=1);


require __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=UTF-8');

try {
    $pdo = database();
    $stmt = $pdo->query(
        "SELECT slug, title, description_text, youtube_video_id
         FROM kits
         WHERE status = 'published'
         ORDER BY created_at DESC"
    );
    $kits = $stmt->fetchAll();

    echo json_encode([
        'ok' => true,
        'kits' => $kits,
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $error) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $error->getMessage(),
    ]);
}