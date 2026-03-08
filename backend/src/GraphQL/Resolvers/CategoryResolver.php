<?php

declare(strict_types=1);

namespace App\GraphQL\Resolvers;

use App\Database\Connection;

class CategoryResolver
{
    public static function resolveAll(): array
    {
        $pdo = Connection::getInstance()->getPdo();
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY id");
        return $stmt->fetchAll();
    }
}
