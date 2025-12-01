<?php

namespace App\Application\Category\Query;

readonly class FindCategoryByIdQuery
{
    public function __construct(
        public int $id
    )
    {
    }
}
