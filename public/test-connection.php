<?php
declare(strict_types=1);

// Arquivo temporário só pra confirmar que o PHP consegue falar com o MySQL.
// Depois que funcionar, pode apagar este arquivo.

require __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=UTF-8');

try {
    $pdo = database();
    $dbName = $pdo->query('SELECT DATABASE()')->fetchColumn();
    echo json_encode([
        'ok' => true,
        'message' => 'Conectado com sucesso ao banco: ' . $dbName,
    ]);
} catch (Throwable $error) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $error->getMessage(),
    ]);
}
