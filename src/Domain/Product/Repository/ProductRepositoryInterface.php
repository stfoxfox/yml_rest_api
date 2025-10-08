<?php

namespace App\Domain\Product\Repository;

use App\Domain\Product\Entity\Product;

interface ProductRepositoryInterface
{
    public function add(Product $product): void;

    public function findById(int $id): ?Product;
}
