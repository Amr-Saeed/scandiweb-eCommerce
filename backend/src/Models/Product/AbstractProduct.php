<?php

declare(strict_types=1);

namespace App\Models\Product;

use App\Database\Connection;
use PDO;

abstract class AbstractProduct
{
    protected string $id;
    protected string $name;
    protected bool $inStock;
    protected string $description;
    protected string $category;
    protected string $brand;
    protected PDO $pdo;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->name = $data['name'];
        $this->inStock = (bool) $data['in_stock'];
        $this->description = $data['description'] ?? '';
        $this->category = $data['category_name'] ?? $data['category'] ?? '';
        $this->brand = $data['brand'] ?? '';
        $this->pdo = Connection::getInstance()->getPdo();
    }

    abstract public function getType(): string;

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isInStock(): bool
    {
        return $this->inStock;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

    /**
     * @return string[]
     */
    public function getGallery(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT image_url FROM product_galleries WHERE product_id = :id ORDER BY sort_order"
        );
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPrices(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.amount, c.label, c.symbol
             FROM prices p
             JOIN currencies c ON p.currency_label = c.label
             WHERE p.product_id = :id"
        );
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll();
    }

    /**
     * @return array<int, string>
     */
    public function getAttributeSetIds(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT attribute_set_id FROM product_attributes WHERE product_id = :id"
        );
        $stmt->execute(['id' => $this->id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'inStock' => $this->inStock,
            'description' => $this->description,
            'category' => $this->category,
            'brand' => $this->brand,
        ];
    }
}
