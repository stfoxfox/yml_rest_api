<?php

namespace App\Domain\Category\Repository;

use App\Domain\Category\Entity\Category;

interface CategoryRepositoryInterface
{
    public function add(Category $category): void;

    public function findOneById(int $id): ?Category;
}
