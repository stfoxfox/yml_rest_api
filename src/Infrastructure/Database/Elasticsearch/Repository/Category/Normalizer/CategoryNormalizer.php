<?php

namespace App\Infrastructure\Database\Elasticsearch\Repository\Category\Normalizer;

use App\Domain\Category\Entity\Category;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

readonly class CategoryNormalizer implements NormalizerInterface
{
    /**
     * @param Category $data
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
                'parentId' => $data->parentId,
                'name' => $data->name,
            ],
            'doc_as_upsert' => true,
        ]);
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof Category;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Category::class => true,
        ];
    }
}
