<?php

namespace App\Application\Category\Query;

use App\Application\QueryHandler;
use App\Domain\Category\Entity\Category;
use App\Domain\Category\Service\FindCategoryServiceInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class FindCategoryByIdQueryHandler implements QueryHandler
{
    public function __construct(
        private FindCategoryServiceInterface $findCategoryService,
    ) {
    }

    public function __invoke(FindCategoryByIdQuery $query): Category
    {
        return $this->findCategoryService->findOneById($query->id);
    }
}
