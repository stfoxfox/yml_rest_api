<?php

namespace App\Tests\Fixture\Domain;

use App\Domain\Product\Entity\Product;

final class ProductFixture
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
    ): Product {
        return new Product(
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
            properties: $properties ?? [PropertyFixture::getOne()]
        );
    }
}
