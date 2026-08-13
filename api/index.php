<?php

declare(strict_types=1);

use App\Http\JsonResponse;

try {
    $router = require dirname(__DIR__) . '/bootstrap.php';

    $router->dispatch(
        $_SERVER['REQUEST_METHOD'],
        $_SERVER['REQUEST_URI']
    );

}catch (Throwable $error) {
    http_response_code(500);

    echo json_encode([
        'ok' => false,
        'error' => 'Internal server error',
        'message' => $error->getMessage(),
        'file' => $error->getFile(),
        'line' => $error->getLine(),
    ], JSON_UNESCAPED_UNICODE);
}