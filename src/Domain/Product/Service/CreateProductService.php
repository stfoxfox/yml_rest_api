<?php

namespace App\Domain\Product\Service;

use App\Domain\Product\Entity\Product;
use App\Domain\Product\Exception\CreateProductException;
use App\Domain\Product\Repository\ProductRepositoryInterface;

readonly class CreateProductService implements CreateProductServiceInterface
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    )
    {
    }

    public function create(Product $product): void
    {
        try {
            $this->productRepository->add($product);
        } catch (\Throwable $exception) {
            throw new CreateProductException(
                sprintf('Create product error: %s', $exception->getMessage()),
                $exception->getCode(),
                $exception
            );
        }
    }
}
