<?php

namespace App\Application\Product\Query\Mapper;

use App\Application\Product\Query\Dto\PropertyDto;
use App\Domain\Product\Entity\Embedded\Property;

final class PropertyMapper
{
    public function toDto(Property $property): PropertyDto
    {
        return new PropertyDto(
            name: $property->name,
            value: $property->value,
            unit: $property->unit,
        );
    }
}
