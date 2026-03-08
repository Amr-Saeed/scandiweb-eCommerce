<?php

declare(strict_types=1);

namespace App\Controller;

use GraphQL\GraphQL;
use GraphQL\Error\DebugFlag;
use App\GraphQL\SchemaBuilder;

class GraphQLController
{
    public function handle(): void
    {
        $rawInput = file_get_contents('php://input');
        $input = json_decode($rawInput ?: '{}', true);

        $query = $input['query'] ?? '';
        $variables = $input['variables'] ?? null;

        $schema = SchemaBuilder::build();

        $result = GraphQL::executeQuery(
            $schema,
            $query,
            null,
            null,
            $variables
        );

        $output = $result->toArray(DebugFlag::INCLUDE_DEBUG_MESSAGE);

        header('Content-Type: application/json');
        echo json_encode($output);
    }
}
