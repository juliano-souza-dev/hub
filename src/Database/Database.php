<?php

declare(strict_types=1);

namespace App\Database;


use PDO;
use RuntimeException;

final class Database
{
    private ?PDO $connection = null;

    public function __construct(
        private readonly string $envPath
    ) {}

    public function connection(): PDO
    {
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        if (!is_file($this->envPath)) {
            throw new RuntimeException(
                'Arquivo de configuração do banco não encontrado.'
            );
        }

        $env = require $this->envPath;

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $env['db_host'],
            $env['db_name']
        );

        return $this->connection = new PDO(
            $dsn,
            $env['db_user'],
            $env['db_pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
}