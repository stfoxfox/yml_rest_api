<?php

namespace App\Application\Import\Command\Denormalizer;

use App\Application\Import\Command\Dto\YmlDto;
use App\Domain\Category\Entity\Category;
use App\Domain\Product\Entity\Product;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

readonly class YmlDtoDenormalizer implements DenormalizerInterface
{
    public function __construct(
        private CategoryDenormalizer $categoryDenormalizer,
        private ProductDenormalizer $productDenormalizer,
    ) {
    }

    /**
     * @param array $data
     * @param string $type
     * @param string|null $format
     * @param array $context
     *
     * @return YmlDto
     * @throws ExceptionInterface
     */
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): YmlDto
    {
        $categories = $data['shop']['categories']['category'] ?? [];
        if (!empty($categories) && !isset($categories[0])) {
            $categories = [$categories];
        }

        $products = $data['shop']['offers']['offer'] ?? [];
        if (!empty($products) && !isset($products[0])) {
            $products = [$products];
        }

        return new YmlDto(
            categories: array_map(function (array $item) use ($context) {
                return $this->categoryDenormalizer->denormalize(
                    data: $item,
                    type: Category::class,
                    context: array_merge($context, ['source' => 'yml'])
                );
            }, $categories),
            products: array_map(function (array $item) use ($context) {
                return $this->productDenormalizer->denormalize(
                    data: $item,
                    type: Product::class,
                    context: array_merge($context, ['source' => 'yml'])
                );
            }, $products)
        );
    }

    public function supportsDenormalization(
        mixed $data,
        string $type,
        ?string $format = null,
        array $context = []
    ): bool {
        return $type === YmlDto::class;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            YmlDto::class => true,
        ];
    }
}
