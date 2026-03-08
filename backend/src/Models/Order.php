<?php

declare(strict_types=1);

namespace App\Models;

use App\Database\Connection;
use PDO;

class Order
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::getInstance()->getPdo();
    }

    public function create(array $items): array
    {
        $this->pdo->beginTransaction();

        try {
            // Calculate total
            $total = 0;
            foreach ($items as $item) {
                $stmt = $this->pdo->prepare(
                    "SELECT amount FROM prices WHERE product_id = :productId LIMIT 1"
                );
                $stmt->execute(['productId' => $item['productId']]);
                $price = $stmt->fetch();
                if ($price) {
                    $total += (float) $price['amount'] * (int) $item['quantity'];
                }
            }

            // Create order
            $stmt = $this->pdo->prepare("INSERT INTO orders (total) VALUES (:total)");
            $stmt->execute(['total' => $total]);
            $orderId = (int) $this->pdo->lastInsertId();

            // Create order items
            foreach ($items as $item) {
                $stmt = $this->pdo->prepare(
                    "INSERT INTO order_items (order_id, product_id, quantity) VALUES (:orderId, :productId, :quantity)"
                );
                $stmt->execute([
                    'orderId' => $orderId,
                    'productId' => $item['productId'],
                    'quantity' => $item['quantity'],
                ]);
                $orderItemId = (int) $this->pdo->lastInsertId();

                // Save selected attributes
                if (!empty($item['selectedAttributes'])) {
                    foreach ($item['selectedAttributes'] as $attr) {
                        $stmt = $this->pdo->prepare(
                            "INSERT INTO order_item_attributes (order_item_id, attribute_set_id, attribute_item_id)
                             VALUES (:orderItemId, :setId, :itemId)"
                        );
                        $stmt->execute([
                            'orderItemId' => $orderItemId,
                            'setId' => $attr['attributeSetId'],
                            'itemId' => $attr['attributeItemId'],
                        ]);
                    }
                }
            }

            $this->pdo->commit();

            return [
                'id' => $orderId,
                'total' => round($total, 2),
            ];
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
