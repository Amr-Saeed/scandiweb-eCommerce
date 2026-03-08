<?php

declare(strict_types=1);

namespace App\Models;

class Category extends AbstractModel
{
    protected static function getTableName(): string
    {
        return 'categories';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAllCategories(): array
    {
        return $this->findAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByName(string $name): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE name = :name");
        $stmt->execute(['name' => $name]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}
