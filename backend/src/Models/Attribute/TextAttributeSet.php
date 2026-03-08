<?php

declare(strict_types=1);

namespace App\Models\Attribute;

class TextAttributeSet extends AbstractAttributeSet
{
    public function getType(): string
    {
        return 'text';
    }
}
