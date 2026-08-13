<?php

declare(strict_types=1);

use App\Controllers\ContentController;
use App\Database\Database;
use App\Http\Router;
use App\Repositories\ContentRepository;
use App\Repositories\UserKitProgressRepository;
use App\Services\ContentService;

require __DIR__ . '/autoload.php';

// Database
$database = new Database(
    __DIR__ . '/config/env.php'
);

$pdo = $database->connection();

// Repositories
$contentRepository = new ContentRepository($pdo);

$userKitProgressRepository = new UserKitProgressRepository($pdo);

// Services
$contentService = new ContentService(
    $contentRepository,
    $userKitProgressRepository
);

// Controllers
$contentController = new ContentController(
    $contentService
);

// Router
$router = new Router();

// Routes
$registerRoutes = require __DIR__ . '/routes/api.php';

$registerRoutes(
    $router,
    $contentController
);

return $router;