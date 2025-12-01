<?php

namespace App\Application\Product\Query\Mapper;

use App\Domain\Product\Entity\Embedded\Property;
use App\Infrastructure\Http\Product\Response\Dto\PropertyDto;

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
