<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use GraphQL\Type\Definition\Type;
use App\GraphQL\TypeRegistry;
use App\GraphQL\Resolvers\ProductResolver;

class ProductQuery
{
    public static function build(TypeRegistry $types): array
    {
        return [
            'products' => [
                'type' => Type::listOf($types->productType()),
                'args' => [
                    'category' => Type::string(),
                ],
                'resolve' => fn($root, array $args) => ProductResolver::resolveAll($args['category'] ?? null),
            ],
            'product' => [
                'type' => $types->productType(),
                'args' => [
                    'id' => Type::nonNull(Type::string()),
                ],
                'resolve' => fn($root, array $args) => ProductResolver::resolveById($args['id']),
            ],
        ];
    }
}
