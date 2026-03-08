<?php

declare(strict_types=1);

namespace App\Models\Attribute;

class SwatchAttributeSet extends AbstractAttributeSet
{
    public function getType(): string
    {
        return 'swatch';
    }
}
