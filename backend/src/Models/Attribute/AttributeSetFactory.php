<?php

declare(strict_types=1);

namespace App\Models\Attribute;

class AttributeSetFactory
{
    /** @var array<string, class-string<AbstractAttributeSet>> */
    private static array $typeMap = [
        'text' => TextAttributeSet::class,
        'swatch' => SwatchAttributeSet::class,
    ];

    public static function create(array $data): AbstractAttributeSet
    {
        $type = $data['type'] ?? 'text';
        $class = self::$typeMap[$type] ?? TextAttributeSet::class;
        return new $class($data);
    }
}
