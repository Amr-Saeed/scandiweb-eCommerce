<?php

declare(strict_types=1);

namespace App\GraphQL\Types;

use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\Type;

class AttributeItemType
{
    public static function build(): ObjectType
    {
        return new ObjectType([
            'name' => 'Attribute',
            'fields' => [
                'id' => Type::nonNull(Type::string()),
                'displayValue' => [
                    'type' => Type::string(),
                    'resolve' => fn($attr) => $attr['displayValue'] ?? $attr['display_value'] ?? '',
                ],
                'value' => Type::string(),
            ],
        ]);
    }
}
