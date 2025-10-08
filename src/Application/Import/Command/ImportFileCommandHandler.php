<?php

namespace App\Application\Import\Command;

use App\Application\Category\Command\CreateCategoryCommand;
use App\Application\CommandBus;
use App\Application\CommandHandler;
use App\Application\Import\Command\Dto\YmlDto;
use App\Application\Import\Exception\ImportFileException;
use App\Application\Product\Command\CreateProductCommand;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[AsMessageHandler]
readonly class ImportFileCommandHandler implements CommandHandler
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private SerializerInterface $serializer,
        private CommandBus $commandBus,
    ) {
    }

    /**
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     * @throws ImportFileException
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function __invoke(ImportFileCommand $command): void
    {
        try {
            $response = $this->httpClient->request('GET', $command->url);
        } catch (\Throwable $e) {
            throw new ImportFileException(
                sprintf("Failed to load file %s, error: %s", $command->url, $e->getMessage()),
                0,
                $e
            );
        }

        if ($response->getStatusCode() !== 200) {
            throw new ImportFileException(
                sprintf("Failed to load file content, response code %d", $response->getStatusCode()),
            );
        }

        $content = $response->getContent();

        $data = $this->serializer->decode(
            $content,
            'xml',
            [XmlEncoder::DECODER_IGNORED_NODE_TYPES => [\XML_DOCUMENT_TYPE_NODE],]
        );

        $dto = $this->serializer->denormalize($data, YmlDto::class);

        foreach ($dto->categories as $category) {
            $this->commandBus->dispatch(new CreateCategoryCommand($category));
        }

        foreach ($dto->products as $product) {
            $this->commandBus->dispatch(new CreateProductCommand($product));
        }
    }
}
