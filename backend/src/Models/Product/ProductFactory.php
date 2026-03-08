<?php

declare(strict_types=1);

namespace App\Models\Product;

class ProductFactory
{
    /** @var array<string, class-string<AbstractProduct>> */
    private static array $typeMap = [
        'clothes' => ClothesProduct::class,
        'tech' => TechProduct::class,
    ];

    public static function create(array $data): AbstractProduct
    {
        $category = $data['category_name'] ?? $data['category'] ?? '';
        $class = self::$typeMap[$category] ?? TechProduct::class;
        return new $class($data);
    }
}
