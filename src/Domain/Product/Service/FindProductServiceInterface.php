<?php

namespace App\Domain\Product\Service;

use App\Domain\Product\Entity\Product;

interface FindProductServiceInterface
{
    public function findOneById(int $id): Product;
}
