<?php

namespace App\Application\Product\Query\Mapper;

use App\Application\Product\Query\Dto\ProductDto;
use App\Application\Product\Query\Dto\PropertyDto;
use App\Domain\Product\Entity\Embedded\Property;
use App\Domain\Product\Entity\Product;

final readonly class ProductMapper
{
    public function __construct(
        private PropertyMapper $propertyMapper
    ) {
    }

    public function toDto(Product $product): ProductDto
    {
        return new ProductDto(
            id: $product->id,
            name: $product->name,
            url: $product->url,
            price: $product->price,
            oldPrice: $product->oldPrice,
            currency: $product->currency,
            images: $product->images,
            categories: $product->categories,
            vendor: $product->vendor,
            vendorCode: $product->vendorCode,
            model: $product->model,
            description: $product->description,
            countryOfOrigin: $product->countryOfOrigin,
            properties: array_map(function (Property $property): PropertyDto {
                return $this->propertyMapper->toDto($property);
            }, $product->properties),
        );
    }
}
