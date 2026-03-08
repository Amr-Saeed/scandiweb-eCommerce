<?php

declare(strict_types=1);

namespace App\GraphQL\Types;

use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\Type;
use App\GraphQL\TypeRegistry;
use App\GraphQL\Resolvers\AttributeResolver;

class AttributeSetType
{
    public static function build(TypeRegistry $types): ObjectType
    {
        return new ObjectType([
            'name' => 'AttributeSet',
            'fields' => fn() => [
                'id' => Type::nonNull(Type::string()),
                'name' => Type::nonNull(Type::string()),
                'type' => Type::nonNull(Type::string()),
                'items' => [
                    'type' => Type::listOf($types->attributeItemType()),
                    'resolve' => fn($attributeSet) => AttributeResolver::resolveItems($attributeSet['id']),
                ],
            ],
        ]);
    }
}
