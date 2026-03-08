<?php

declare(strict_types=1);

namespace App\Models\Attribute;

class AttributeFactory
{
    /** @var array<string, class-string<AbstractAttribute>> */
    private static array $typeMap = [
        'text' => TextAttribute::class,
        'swatch' => SwatchAttribute::class,
    ];

    public static function create(array $data): AbstractAttribute
    {
        $type = $data['type'] ?? 'text';
        $class = self::$typeMap[$type] ?? TextAttribute::class;
        return new $class($data);
    }
}
