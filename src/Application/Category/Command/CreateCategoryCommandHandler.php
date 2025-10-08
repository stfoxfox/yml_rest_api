<?php

namespace App\Application\Category\Command;

use App\Application\CommandHandler;
use App\Domain\Category\Exception\CreateCategoryException;
use App\Domain\Category\Service\CreateCategoryServiceInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class CreateCategoryCommandHandler implements CommandHandler
{
    public function __construct(
        private CreateCategoryServiceInterface $createCategoryService,
    ) {
    }

    /**
     * @throws CreateCategoryException
     */
    public function __invoke(CreateCategoryCommand $command): void
    {
        $this->createCategoryService->create($command->category);
    }
}
