<?php

namespace App\Application\Category\Command;

use App\Application\Command;
use App\Domain\Category\Entity\Category;

readonly class CreateCategoryCommand implements Command
{
    public function __construct(
        public Category $category,
    )
    {
    }
}
