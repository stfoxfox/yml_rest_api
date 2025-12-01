<?php

namespace App\Domain\Category\Service;

use App\Domain\Category\Entity\Category;

interface FindCategoryServiceInterface
{
    public function findOneById(int $id): Category;
}
