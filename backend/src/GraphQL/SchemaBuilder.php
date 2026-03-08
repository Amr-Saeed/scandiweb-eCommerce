<?php

declare(strict_types=1);

namespace App\GraphQL;

use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Schema;
use App\GraphQL\Queries\CategoryQuery;
use App\GraphQL\Queries\ProductQuery;
use App\GraphQL\Mutations\PlaceOrderMutation;

class SchemaBuilder
{
    public static function build(): Schema
    {
        $types = TypeRegistry::getInstance();

        $queryType = new ObjectType([
            'name' => 'Query',
            'fields' => array_merge(
                CategoryQuery::build($types),
                ProductQuery::build($types),
            ),
        ]);

        $mutationType = new ObjectType([
            'name' => 'Mutation',
            'fields' => PlaceOrderMutation::build($types),
        ]);

        return new Schema([
            'query' => $queryType,
            'mutation' => $mutationType,
        ]);
    }
}
