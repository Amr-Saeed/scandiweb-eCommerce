<?php

declare(strict_types=1);

namespace App\Models\Attribute;

class SwatchAttribute extends AbstractAttribute
{
    public function getType(): string
    {
        return 'swatch';
    }
}
