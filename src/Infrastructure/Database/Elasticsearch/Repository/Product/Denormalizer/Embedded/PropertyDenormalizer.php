<?php

namespace App\Infrastructure\Database\Elasticsearch\Repository\Product\Denormalizer\Embedded;

use App\Domain\Product\Entity\Embedded\Property;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

readonly class PropertyDenormalizer implements DenormalizerInterface
{
    /**
     * @param array $data
     * @param string $type
     * @param string|null $format
     * @param array $context
     *
     * @return Property
     */
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): Property
    {
        return new Property(
            name: $data['name'],
            value: $data['value'],
            unit: $data['unit'],
        );
    }

    public function supportsDenormalization(
        mixed $data,
        string $type,
        ?string $format = null,
        array $context = []
    ): bool {
        return $type === Property::class && isset($data['source']) && $data['source'] === 'elasticsearch';
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Property::class => true,
        ];
    }
}
