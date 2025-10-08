<?php

namespace App\Domain\Category\Service;

use App\Domain\Category\Entity\Category;
use App\Domain\Category\Exception\CreateCategoryException;
use App\Domain\Category\Repository\CategoryRepositoryInterface;

readonly class CreateCategoryService implements CreateCategoryServiceInterface
{
    public function __construct(
        private CategoryRepositoryInterface $categoryRepository
    ) {
    }

    public function create(Category $category): void
    {
        try {
            $this->categoryRepository->add($category);
        } catch (\Throwable $exception) {
            throw new CreateCategoryException(
                sprintf("Create category error: %s", $exception->getMessage()),
                $exception->getCode(),
                $exception
            );
        }
    }
}
