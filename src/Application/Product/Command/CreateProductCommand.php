<?php

namespace App\Application\Product\Command;

use App\Application\Command;
use App\Domain\Product\Entity\Product;

readonly class CreateProductCommand implements Command
{
    public function __construct(
        public Product $product,
    )
    {
    }
}
