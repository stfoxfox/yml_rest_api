<?php

namespace App\Domain\Product\Service;

use App\Domain\Product\Entity\Product;
use App\Domain\Product\Exception\CreateProductException;

interface CreateProductServiceInterface
{
    /**
     * @param Product $product
     *
     * @return void
     *
     * @throws CreateProductException
     */
    public function create(Product $product): void;
}
