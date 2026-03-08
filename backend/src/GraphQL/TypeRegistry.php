<?php

declare(strict_types=1);

namespace App\GraphQL;

use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\InputObjectType;
use GraphQL\Type\Definition\Type;
use App\GraphQL\Types\CategoryType;
use App\GraphQL\Types\ProductType;
use App\GraphQL\Types\AttributeSetType;
use App\GraphQL\Types\AttributeItemType;
use App\GraphQL\Types\PriceType;
use App\GraphQL\Types\CurrencyType;

class TypeRegistry
{
    private static ?TypeRegistry $instance = null;

    private ?ObjectType $categoryType = null;
    private ?ObjectType $productType = null;
    private ?ObjectType $attributeSetType = null;
    private ?ObjectType $attributeItemType = null;
    private ?ObjectType $priceType = null;
    private ?ObjectType $currencyType = null;
    private ?InputObjectType $orderItemInput = null;
    private ?InputObjectType $selectedAttributeInput = null;

    private function __construct()
    {
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function categoryType(): ObjectType
    {
        if ($this->categoryType === null) {
            $this->categoryType = CategoryType::build();
        }
        return $this->categoryType;
    }

    public function productType(): ObjectType
    {
        if ($this->productType === null) {
            $this->productType = ProductType::build($this);
        }
        return $this->productType;
    }

    public function attributeSetType(): ObjectType
    {
        if ($this->attributeSetType === null) {
            $this->attributeSetType = AttributeSetType::build($this);
        }
        return $this->attributeSetType;
    }

    public function attributeItemType(): ObjectType
    {
        if ($this->attributeItemType === null) {
            $this->attributeItemType = AttributeItemType::build();
        }
        return $this->attributeItemType;
    }

    public function priceType(): ObjectType
    {
        if ($this->priceType === null) {
            $this->priceType = PriceType::build($this);
        }
        return $this->priceType;
    }

    public function currencyType(): ObjectType
    {
        if ($this->currencyType === null) {
            $this->currencyType = CurrencyType::build();
        }
        return $this->currencyType;
    }

    public function orderItemInput(): InputObjectType
    {
        if ($this->orderItemInput === null) {
            $this->orderItemInput = new InputObjectType([
                'name' => 'OrderItemInput',
                'fields' => [
                    'productId' => Type::nonNull(Type::string()),
                    'quantity' => Type::nonNull(Type::int()),
                    'selectedAttributes' => Type::listOf($this->selectedAttributeInput()),
                ],
            ]);
        }
        return $this->orderItemInput;
    }

    public function selectedAttributeInput(): InputObjectType
    {
        if ($this->selectedAttributeInput === null) {
            $this->selectedAttributeInput = new InputObjectType([
                'name' => 'SelectedAttributeInput',
                'fields' => [
                    'attributeSetId' => Type::nonNull(Type::string()),
                    'attributeItemId' => Type::nonNull(Type::string()),
                ],
            ]);
        }
        return $this->selectedAttributeInput;
    }
}
