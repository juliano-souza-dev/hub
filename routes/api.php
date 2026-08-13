<?php

declare(strict_types=1);

use App\Controllers\ContentController;
use App\Http\Router;

return static function (
    Router $router,
    ContentController $contentController
): void {

    $router->get('/api/content', [
        $contentController,
        'index',
    ]);

    $router->post('/api/content/start', [
        $contentController,
        'start',
    ]);
};