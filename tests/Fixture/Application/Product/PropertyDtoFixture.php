<?php

namespace App\Tests\Fixture\Application\Product;

use App\Application\Product\Query\Dto\PropertyDto;

final class PropertyDtoFixture
{
    public static function getOne(
        ?string $name = null,
        ?string $value = null,
        ?string $unit = null,
    ): PropertyDto {
        return new PropertyDto(
            name: $name ?? 'Property name',
            value: $value ?? 'value',
            unit: $unit,
        );
    }
}
