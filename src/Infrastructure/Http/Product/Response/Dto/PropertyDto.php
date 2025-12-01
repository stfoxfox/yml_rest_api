<?php

namespace App\Infrastructure\Http\Product\Response\Dto;

readonly class PropertyDto
{
    public function __construct(
        public string $name,
        public string $value,
        public ?string $unit,
    ) {
    }
}
