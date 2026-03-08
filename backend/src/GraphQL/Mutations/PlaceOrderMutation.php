<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\Type;
use App\GraphQL\TypeRegistry;
use App\Models\Order;

class PlaceOrderMutation
{
    public static function build(TypeRegistry $types): array
    {
        return [
            'placeOrder' => [
                'type' => new ObjectType([
                    'name' => 'OrderResult',
                    'fields' => [
                        'id' => Type::nonNull(Type::int()),
                        'total' => Type::nonNull(Type::float()),
                    ],
                ]),
                'args' => [
                    'items' => Type::nonNull(Type::listOf(Type::nonNull($types->orderItemInput()))),
                ],
                'resolve' => function ($root, array $args) {
                    $order = new Order();
                    return $order->create($args['items']);
                },
            ],
        ];
    }
}
