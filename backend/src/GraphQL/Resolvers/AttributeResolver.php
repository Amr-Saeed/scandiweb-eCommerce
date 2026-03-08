<?php

declare(strict_types=1);

namespace App\GraphQL\Resolvers;

use App\Database\Connection;
use App\Models\Attribute\AttributeSetFactory;
use App\Models\Attribute\AttributeFactory;

class AttributeResolver
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function resolveForProduct(string $productId): array
    {
        $pdo = Connection::getInstance()->getPdo();
        $stmt = $pdo->prepare(
            "SELECT ats.id, ats.name, ats.type
             FROM attribute_sets ats
             JOIN product_attributes pa ON ats.id = pa.attribute_set_id
             WHERE pa.product_id = :productId"
        );
        $stmt->execute(['productId' => $productId]);
        $rows = $stmt->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            $attributeSet = AttributeSetFactory::create($row);
            $result[] = [
                'id' => $attributeSet->getId(),
                'name' => $attributeSet->getName(),
                'type' => $attributeSet->getType(),
            ];
        }

        return $result;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function resolveItems(string $attributeSetId): array
    {
        $pdo = Connection::getInstance()->getPdo();
        $stmt = $pdo->prepare(
            "SELECT ai.id, ai.display_value, ai.value, ats.type
             FROM attribute_items ai
             JOIN attribute_sets ats ON ai.attribute_set_id = ats.id
             WHERE ai.attribute_set_id = :setId"
        );
        $stmt->execute(['setId' => $attributeSetId]);
        $rows = $stmt->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            $attribute = AttributeFactory::create($row);
            $result[] = [
                'id' => $attribute->getId(),
                'displayValue' => $attribute->getDisplayValue(),
                'value' => $attribute->getValue(),
            ];
        }

        return $result;
    }
}
