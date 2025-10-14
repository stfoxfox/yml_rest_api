<?php

namespace App\Application\Product\Query;

use App\Application\Query;

readonly class FindProductByIdQuery implements Query
{
    public function __construct(
        public int $id
    )
    {
    }
}
