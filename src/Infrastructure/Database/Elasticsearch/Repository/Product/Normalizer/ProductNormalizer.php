<?php

namespace App\Infrastructure\Database\Elasticsearch\Repository\Product\Normalizer;

use App\Domain\Product\Entity\Embedded\Property;
use App\Domain\Product\Entity\Product;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

readonly class ProductNormalizer implements NormalizerInterface
{
    public function __construct(
        private PropertyNormalizer $propertyNormalizer
    )
    {
    }

    /**
     * @param Product $data
     * @param string|null $format
     * @param array $context
     *
     * @return string
     */
    public function normalize(mixed $data, ?string $format = null, array $context = []): string
    {
        return json_encode([
            'doc' => [
                'id' => $data->id,
                'name' => $data->getName(),
                'url' => $data->url,
                'price' => $data->price,
                'oldPrice' => $data->oldPrice,
                'currency' => $data->currency,
                'images' => $data->images,
                'categories' => $data->categories,
                'vendor' => $data->vendor,
                'vendorCode' => $data->vendorCode,
                'model' => $data->model,
                'description' => $data->description,
                'countryOfOrigin' => $data->countryOfOrigin,
                'properties' => array_map(function (Property $property) {
                    return $this->propertyNormalizer->normalize($property);
                }, $data->properties),
            ],
            'doc_as_upsert' => true,
        ]);
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof Product;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Product::class => true,
        ];
    }
}
