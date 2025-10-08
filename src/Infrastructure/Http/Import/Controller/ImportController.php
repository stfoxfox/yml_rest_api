<?php

namespace App\Infrastructure\Http\Import\Controller;

use App\Application\CommandBus;
use App\Application\Import\Command\ImportFileCommand;
use App\Application\QueryBus;
use App\Infrastructure\Http\Import\Request\Dto\ImportDto;
use App\Infrastructure\Http\Shared\Response\NoContentResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class ImportController extends AbstractController
{
    public function __construct(
        private readonly QueryBus $queryBus,
        private readonly CommandBus $commandBus,
    )
    {
    }

    #[Route(path: "/api/v1/import", name: "import", methods: "POST")]
    public function import(#[MapRequestPayload] ImportDto $dto): NoContentResponse
    {
        $this->commandBus->dispatch(new ImportFileCommand($dto->url));

        return new NoContentResponse();
    }
}
