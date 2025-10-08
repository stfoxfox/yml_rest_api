<?php

namespace App\Domain\Product\Entity;

use App\Domain\Product\Entity\Embedded\Property;

readonly class Product
{
    public function __construct(
        public int $id,
        public ?string $name,
        public string $url,
        public float $price,
        public ?float $oldPrice,
        public string $currency,
        /**
         * @var string
         */
        public array $images,
        public array $categories,
        public string $vendor,
        public string $vendorCode,
        public string $model,
        public ?string $description,
        public ?string $countryOfOrigin,
        /**
         * @var Property[]
         */
        public array $properties
    ) {
    }

    public function getName(): string
    {
        if (empty($this->name)) {
            return sprintf('%s %s', $this->vendor, $this->model);
        }

        return $this->name;
    }
}
