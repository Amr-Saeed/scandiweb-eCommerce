<?php

declare(strict_types=1);

namespace App\GraphQL\Types;

use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\Type;
use App\GraphQL\TypeRegistry;

class PriceType
{
    public static function build(TypeRegistry $types): ObjectType
    {
        return new ObjectType([
            'name' => 'Price',
            'fields' => fn() => [
                'amount' => Type::nonNull(Type::float()),
                'currency' => [
                    'type' => Type::nonNull($types->currencyType()),
                    'resolve' => fn($price) => [
                        'label' => $price['label'] ?? $price['currency_label'] ?? '',
                        'symbol' => $price['symbol'] ?? '',
                    ],
                ],
            ],
        ]);
    }
}
