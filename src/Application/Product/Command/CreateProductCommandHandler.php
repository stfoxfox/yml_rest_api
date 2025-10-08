<?php

namespace App\Application\Product\Command;

use App\Application\CommandHandler;
use App\Domain\Product\Service\CreateProductServiceInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class CreateProductCommandHandler implements CommandHandler
{
    public function __construct(
        private CreateProductServiceInterface $createProductService,
    )
    {
    }

    public function __invoke(CreateProductCommand $command): void
    {
        $this->createProductService->create($command->product);
    }
}
