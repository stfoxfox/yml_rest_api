<?php

namespace App\Tests\Fixture\Application\Product;

use App\Infrastructure\Http\Product\Response\Dto\ProductDto;

final class ProductDtoFixture
{
    public static function getOne(
        ?int $id = null,
        ?string $name = null,
        ?string $url = null,
        ?float $price = null,
        ?float $oldPrice = null,
        ?string $currency = null,
        ?array $images = null,
        ?array $categories = null,
        ?string $vendor = null,
        ?string $vendorCode = null,
        ?string $model = null,
        ?string $description = null,
        ?string $countryOfOrigin = null,
        ?array $properties = []
    ): ProductDto {
        return new ProductDto(
            id: $id ?? 1,
            name: $name,
            url: $url ?? 'https://example.com/product',
            price: $price ?? 100.00,
            oldPrice: $oldPrice,
            currency: $currency ?? 'EUR',
            images: $images ?? ['https://example.com/image.jpg'],
            categories: $categories ?? [1],
            vendor: $vendor ?? 'Test vendor',
            vendorCode: $vendorCode ?? 'vendor_code',
            model: $model ?? 'Test model',
            description: $description ?? 'Test description',
            countryOfOrigin: $countryOfOrigin ?? 'US',
            properties: $properties ?? [PropertyDtoFixture::getOne()]
        );
    }
}
