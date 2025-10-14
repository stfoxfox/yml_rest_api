<?php

namespace App\Application\Product\Query;

use App\Application\Product\Query\Dto\ProductDto;
use App\Application\Product\Query\Mapper\ProductMapper;
use App\Application\QueryHandler;
use App\Domain\Product\Service\FindProductServiceInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class FindProductByIdQueryHandler implements QueryHandler
{
    public function __construct(
        private FindProductServiceInterface $findProductService,
        private ProductMapper $productMapper
    ) {
    }

    public function __invoke(FindProductByIdQuery $query): ProductDto
    {
        return $this->productMapper->toDto(
            $this->findProductService->findOneById($query->id)
        );
    }
}
