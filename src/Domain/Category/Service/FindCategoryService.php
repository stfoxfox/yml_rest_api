<?php

namespace App\Domain\Category\Service;

use App\Domain\Category\Entity\Category;
use App\Domain\Category\Exception\CategoryNotFoundException;
use App\Domain\Category\Repository\CategoryRepositoryInterface;

readonly class FindCategoryService implements FindCategoryServiceInterface
{
    public function __construct(
        private CategoryRepositoryInterface $categoryRepository
    )
    {
    }

    /**
     * @throws CategoryNotFoundException
     */
    public function findOneById(int $id): Category
    {
        $category = $this->categoryRepository->findOneById($id);
        if (is_null($category)) {
            throw new CategoryNotFoundException(sprintf('Category with id %d not found.', $id));
        }

        return $category;
    }
}
