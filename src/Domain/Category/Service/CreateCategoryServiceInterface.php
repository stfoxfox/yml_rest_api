<?php

namespace App\Domain\Category\Service;

use App\Domain\Category\Entity\Category;
use App\Domain\Category\Exception\CreateCategoryException;

interface CreateCategoryServiceInterface
{
    /**
     * @param Category $category
     *
     * @return void
     *
     * @throws CreateCategoryException
     */
    public function create(Category $category): void;
}
