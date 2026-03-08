<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use GraphQL\Type\Definition\Type;
use App\GraphQL\TypeRegistry;
use App\GraphQL\Resolvers\CategoryResolver;

class CategoryQuery
{
    public static function build(TypeRegistry $types): array
    {
        return [
            'categories' => [
                'type' => Type::listOf($types->categoryType()),
                'resolve' => fn() => CategoryResolver::resolveAll(),
            ],
        ];
    }
}
