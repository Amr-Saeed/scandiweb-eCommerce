<?php

declare(strict_types=1);

namespace App\GraphQL\Resolvers;

use App\Database\Connection;

class ProductResolver
{
    public static function resolveAll(?string $category = null): array
    {
        $pdo = Connection::getInstance()->getPdo();

        if ($category && $category !== 'all') {
            $stmt = $pdo->prepare(
                "SELECT p.*, c.name as category
                 FROM products p
                 JOIN categories c ON p.category_id = c.id
                 WHERE c.name = :category"
            );
            $stmt->execute(['category' => $category]);
        } else {
            $stmt = $pdo->query(
                "SELECT p.*, c.name as category
                 FROM products p
                 JOIN categories c ON p.category_id = c.id"
            );
        }

        return $stmt->fetchAll();
    }

    public static function resolveById(string $id): ?array
    {
        $pdo = Connection::getInstance()->getPdo();
        $stmt = $pdo->prepare(
            "SELECT p.*, c.name as category
             FROM products p
             JOIN categories c ON p.category_id = c.id
             WHERE p.id = :id"
        );
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public static function resolveGallery(string $productId): array
    {
        $pdo = Connection::getInstance()->getPdo();
        $stmt = $pdo->prepare(
            "SELECT image_url FROM product_galleries WHERE product_id = :id ORDER BY sort_order"
        );
        $stmt->execute(['id' => $productId]);
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public static function resolvePrices(string $productId): array
    {
        $pdo = Connection::getInstance()->getPdo();
        $stmt = $pdo->prepare(
            "SELECT p.amount, c.label, c.symbol
             FROM prices p
             JOIN currencies c ON p.currency_label = c.label
             WHERE p.product_id = :id"
        );
        $stmt->execute(['id' => $productId]);
        return $stmt->fetchAll();
    }
}
