<?php

namespace App\Infrastructure\Database\Elasticsearch\Repository\Product\Denormalizer;

use App\Domain\Category\Entity\Category;
use App\Domain\Product\Entity\Embedded\Property;
use App\Domain\Product\Entity\Product;
use App\Infrastructure\Database\Elasticsearch\Repository\Product\Denormalizer\Embedded\PropertyDenormalizer;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

readonly class ProductDenormalizer implements DenormalizerInterface
{
    public function __construct(
        private PropertyDenormalizer $propertyDenormalizer,
    )
    {
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): Product
    {
        return new Product(
            id: $data['_source']['id'],
            name: $data['_source']['name'],
            url: $data['_source']['url'],
            price: $data['_source']['price'],
            oldPrice: $data['_source']['oldPrice'],
            currency: $data['_source']['currency'],
            images: $data['_source']['images'],
            categories: $data['_source']['categories'],
            vendor: $data['_source']['vendor'],
            vendorCode: $data['_source']['vendorCode'],
            model: $data['_source']['model'],
            description: $data['_source']['description'],
            countryOfOrigin: $data['_source']['countryOfOrigin'],
            properties: array_map(function (array $item) use ($context) {
                return $this->propertyDenormalizer->denormalize(data: $item, type: Property::class, context: $context);
            }, $data['_source']['properties']),
        );
    }

    public function supportsDenormalization(
        mixed $data,
        string $type,
        ?string $format = null,
        array $context = []
    ): bool {
        return $type === Product::class && isset($context['source']) && $context['source'] === 'elasticsearch';
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Product::class => true,
        ];
    }
}
