<?php

declare(strict_types=1);

namespace App\Http;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(
        string $method,
        string $path,
        callable $handler
    ): void {
        $this->routes[$method][$path] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        $basePath = dirname(dirname($_SERVER['SCRIPT_NAME']));

        if ($basePath !== '/') {
            $path = substr($path, strlen($basePath));
        }

        $path = '/' . ltrim($path, '/');

        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);

            echo json_encode([
                'ok' => false,
                'error' => 'Route not found',
            ]);

            return;
        }

        $handler();
    }
}