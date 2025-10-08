<?php

namespace App\Infrastructure\Database\Elasticsearch\Repository\Category\Denormalizer;

use App\Domain\Category\Entity\Category;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

readonly class CategoryDenormalizer implements DenormalizerInterface
{
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): Category
    {
        return new Category(
            id: $data['_source']['id'],
            parentId: $data['_source']['parentId'],
            name: $data['_source']['name'],
        );
    }

    public function supportsDenormalization(
        mixed $data,
        string $type,
        ?string $format = null,
        array $context = []
    ): bool {
        return $type === Category::class && isset($context['source']) && $context['source'] === 'elasticsearch';
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Category::class => true,
        ];
    }
}
