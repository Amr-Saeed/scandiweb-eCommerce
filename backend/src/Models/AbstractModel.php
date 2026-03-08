<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Connection;
use PDO;

abstract class AbstractModel
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::getInstance()->getPdo();
    }

    abstract protected static function getTableName(): string;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        $table = static::getTableName();
        $stmt = $this->pdo->query("SELECT * FROM {$table}");
        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(string $id): ?array
    {
        $table = static::getTableName();
        $stmt = $this->pdo->prepare("SELECT * FROM {$table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}
