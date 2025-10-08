<?php

namespace App\Infrastructure\Database\Elasticsearch\Repository\Product\Normalizer;

use App\Domain\Product\Entity\Embedded\Property;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

readonly class PropertyNormalizer implements NormalizerInterface
{
    /**
     * @param Property $data
     * @param string|null $format
     * @param array $context
     *
     * @return array
     */
    public function normalize(mixed $data, ?string $format = null, array $context = []): array
    {
        return [
            'name' => $data->name,
            'value' => $data->value,
            'unit' => $data->unit,
        ];
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof Property;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Property::class => true,
        ];
    }
}
