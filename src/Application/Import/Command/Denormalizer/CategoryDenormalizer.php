<?php

namespace App\Application\Import\Command\Denormalizer;

use App\Domain\Category\Entity\Category;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

readonly class CategoryDenormalizer implements DenormalizerInterface
{
    /**
     * @param array $data
     * @param string $type
     * @param string|null $format
     * @param array $context
     *
     * @return Category
     */
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): Category
    {
        return new Category(
            id: $data['@id'],
            parentId: $data['@parentId'] ?? null,
            name: $data['#'],
        );
    }

    public function supportsDenormalization(
        mixed $data,
        string $type,
        ?string $format = null,
        array $context = []
    ): bool {
        return $type === Category::class && isset($context['source']) && $context['source'] === 'yml';
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Category::class => true
        ];
    }
}
