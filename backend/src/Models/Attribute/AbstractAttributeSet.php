<?php

declare(strict_types=1);

namespace App\Models\Attribute;

use App\Database\Connection;
use PDO;

abstract class AbstractAttributeSet
{
    protected string $id;
    protected string $name;
    protected PDO $pdo;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->name = $data['name'];
        $this->pdo = Connection::getInstance()->getPdo();
    }

    abstract public function getType(): string;

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return AbstractAttribute[]
     */
    public function getItems(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT ai.id, ai.display_value, ai.value, ats.type
             FROM attribute_items ai
             JOIN attribute_sets ats ON ai.attribute_set_id = ats.id
             WHERE ai.attribute_set_id = :setId"
        );
        $stmt->execute(['setId' => $this->id]);
        $rows = $stmt->fetchAll();

        return array_map(
            fn(array $row) => AttributeFactory::create($row),
            $rows
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->getType(),
        ];
    }
}
