<?php

declare(strict_types=1);

namespace App\Models\Attribute;

abstract class AbstractAttribute
{
    protected string $id;
    protected string $displayValue;
    protected string $value;

    public function __construct(array $data)
    {
        $this->id = $data['id'];
        $this->displayValue = $data['display_value'] ?? $data['displayValue'] ?? '';
        $this->value = $data['value'] ?? '';
    }

    abstract public function getType(): string;

    public function getId(): string
    {
        return $this->id;
    }

    public function getDisplayValue(): string
    {
        return $this->displayValue;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'displayValue' => $this->displayValue,
            'value' => $this->value,
        ];
    }
}
