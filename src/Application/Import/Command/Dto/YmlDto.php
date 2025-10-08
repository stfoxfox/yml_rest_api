<?php

namespace App\Application\Import\Command\Dto;

use App\Domain\Category\Entity\Category;
use App\Domain\Product\Entity\Product;

readonly class YmlDto
{
    public function __construct(
        /**
         * @var Category[]
         */
        public array $categories,
        /**
         * @var Product[]
         */
        public array $products,
    )
    {
    }

    /**
     * @param int $categoryId
     *
     * @return int[]
     */
    public function getParentCategories(int $categoryId): array
    {
        $categories = array_combine(
            array_map(function (Category $category): int {
                return $category->id;
            }, $this->categories),
            $this->categories
        );

        $ids = [];
        while (true) {
            $ids[] = $categoryId;
            $category = $categories[$categoryId] ?? null;
            if (is_null($category)) {
                break;
            }

            $categoryId = $category->parentId;
            if (is_null($categoryId)) {
                break;
            }
        }

        return $ids;
    }
}
