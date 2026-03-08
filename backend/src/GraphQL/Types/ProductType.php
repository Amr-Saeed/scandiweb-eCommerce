<?php

declare(strict_types=1);

namespace App\GraphQL\Types;

use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\Type;
use App\GraphQL\TypeRegistry;
use App\GraphQL\Resolvers\ProductResolver;
use App\GraphQL\Resolvers\AttributeResolver;

class ProductType
{
    public static function build(TypeRegistry $types): ObjectType
    {
        return new ObjectType([
            'name' => 'Product',
            'fields' => fn() => [
                'id' => Type::nonNull(Type::string()),
                'name' => Type::nonNull(Type::string()),
                'inStock' => [
                    'type' => Type::nonNull(Type::boolean()),
                    'resolve' => fn($product) => (bool) ($product['inStock'] ?? $product['in_stock'] ?? false),
                ],
                'gallery' => [
                    'type' => Type::listOf(Type::string()),
                    'resolve' => fn($product) => ProductResolver::resolveGallery($product['id']),
                ],
                'description' => Type::string(),
                'category' => Type::nonNull(Type::string()),
                'brand' => Type::string(),
                'attributes' => [
                    'type' => Type::listOf($types->attributeSetType()),
                    'resolve' => fn($product) => AttributeResolver::resolveForProduct($product['id']),
                ],
                'prices' => [
                    'type' => Type::listOf($types->priceType()),
                    'resolve' => fn($product) => ProductResolver::resolvePrices($product['id']),
                ],
            ],
        ]);
    }
}
