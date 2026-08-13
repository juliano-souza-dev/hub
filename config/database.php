<?php
declare(strict_types=1);

/**
 * Conexão única com o MySQL (PDO), reaproveitada em todos os endpoints da API.
 * Lê as credenciais de config/env.php (que você cria a partir do env.example.php
 * e NÃO sobe pro Git/versionamento).
 */
function database(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $envPath = __DIR__ . '/env.php';
    if (!is_file($envPath)) {
        throw new RuntimeException(
            'config/env.php não encontrado. Copie config/env.example.php para config/env.php e preencha os dados do banco.'
        );
    }

    $env = require $envPath;

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $env['db_host'],
        $env['db_name']
    );

    $pdo = new PDO($dsn, $env['db_user'], $env['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}
