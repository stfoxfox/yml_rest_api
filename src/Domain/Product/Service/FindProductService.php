<?php

namespace App\Domain\Product\Service;

use App\Domain\Product\Entity\Product;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Domain\Product\Repository\ProductRepositoryInterface;

readonly class FindProductService implements FindProductServiceInterface
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {
    }

    /**
     * @throws ProductNotFoundException
     */
    public function findOneById(int $id): Product
    {
        $product = $this->productRepository->findById($id);
        if (is_null($product)) {
            throw new ProductNotFoundException(sprintf('Product with id %s not found', $id));
        }
        return $product;
    }
}
