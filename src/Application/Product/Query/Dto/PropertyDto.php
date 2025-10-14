<?php

namespace App\Application\Product\Query\Dto;

readonly class PropertyDto
{
    public function __construct(
        public string $name,
        public string $value,
        public ?string $unit,
    ) {
    }
}
