<?php

namespace App\Domain\Product\Entity\Embedded;

readonly class Property
{
    public function __construct(
        public string $name,
        public string $value,
        public ?string $unit,
    ) {
    }
}
