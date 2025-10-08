<?php

namespace App\Application\Import\Command\Denormalizer;

use App\Domain\Product\Entity\Product;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

readonly class ProductDenormalizer implements DenormalizerInterface
{
    public function __construct(
        private PropertyDenormalizer $propertyDenormalizer,
    ) {
    }

    /**
     * @param array $data
     * @param string $type
     * @param string|null $format
     * @param array $context
     *
     * @return Product
     * @throws ExceptionInterface
     */
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): Product
    {
        $properties = $data['param'] ?? [];
        if (!empty($properties) && !isset($properties[0])) {
            $properties = [$properties];
        }

        return new Product(
            id: $data['@id'],
            name: $data['name'] ?? null,
            url: $data['url'],
            price: (float)$data['price'],
            oldPrice: isset($data['oldPrice']) ? (float)$data['oldPrice'] : null,
            currency: $data['currencyId'],
            images: is_array($data['picture']) ? $data['picture'] : [$data['picture']],
            categories: [$data['categoryId']],
            vendor: $data['vendor'] ?? '',
            vendorCode: $data['vendorCode'] ?? '',
            model: $data['model'] ?? '',
            description: $data['description'] ?? null,
            countryOfOrigin: $data['countryOfOrigin'] ?? null,
            properties: array_map(function (array $item) use ($context) {
                return $this->propertyDenormalizer->denormalize(
                    data: $item,
                    type: Product::class,
                    context: $context,
                );
            }, $properties)
        );
    }

    public function supportsDenormalization(
        mixed $data,
        string $type,
        ?string $format = null,
        array $context = []
    ): bool {
        return $type === Product::class && isset($context['source']) && $context['source'] === 'yml';
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Product::class => true,
        ];
    }
}
