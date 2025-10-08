<?php

namespace App\Tests\Fixture\Domain;

use App\Domain\Product\Entity\Embedded\Property;

final class PropertyFixture
{
    public static function getOne(
        ?string $name = null,
        ?string $value = null,
        ?string $unit = null,
    ): Property {
        return new Property(
            name: $name ?? 'Property name',
            value: $value ?? 'value',
            unit: $unit,
        );
    }
}
