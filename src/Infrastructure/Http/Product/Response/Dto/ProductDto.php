<?php

namespace App\Infrastructure\Http\Product\Response\Dto;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

readonly class ProductDto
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
         * @var PropertyDto[]
         */
        #[OA\Property(type: 'array', items: new OA\Items(ref: new Model(type: PropertyDto::class)))]
        public array $properties
    ) {
    }
}
