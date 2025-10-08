<?php

namespace App\Application\Import\Command\Denormalizer;

use App\Domain\Product\Entity\Embedded\Property;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

readonly class PropertyDenormalizer implements DenormalizerInterface
{
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): Property
    {
        return new Property(
            name: $data['@name'],
            value: $data['#'],
            unit: $data['@unit'] ?? null,
        );
    }

    public function supportsDenormalization(
        mixed $data,
        string $type,
        ?string $format = null,
        array $context = []
    ): bool {
        return $type === Property::class && isset($context['source']) && $context['source'] === 'yml';
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Property::class => 'true',
        ];
    }
}
