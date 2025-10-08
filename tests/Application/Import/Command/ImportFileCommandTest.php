<?php

namespace App\Tests\Application\Import\Command;

use App\Application\Category\Command\CreateCategoryCommand;
use App\Application\Command;
use App\Application\CommandBus;
use App\Application\CommandHandler;
use App\Application\Import\Command\ImportFileCommand;
use App\Application\Import\Command\ImportFileCommandHandler;
use App\Application\Import\Exception\ImportFileException;
use App\Application\Product\Command\CreateProductCommand;
use App\Tests\MessageBusTestCase;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class ImportFileCommandTest extends MessageBusTestCase
{
    private HttpClientInterface|MockObject $httpClient;
    private SerializerInterface $serializer;
    private ImportFileCommandHandler $handler;

    protected function setUp(): void
    {
        parent::setUp();

        $this->httpClient = $this->createMock(HttpClientInterface::class);
        $this->serializer = $this->getContainer()->get(SerializerInterface::class);

        $this->handler = new ImportFileCommandHandler(
            httpClient: $this->httpClient,
            serializer: $this->serializer,
            commandBus: $this->commandBus,
        );
    }

    public function testCommandInstanceOf(): void
    {
        $this->assertInstanceOf(
            Command::class,
            new ImportFileCommand(
                url: 'https://example.com/file.xml',
            )
        );
        $this->assertInstanceOf(
            CommandHandler::class,
            $this->getContainer()->get(ImportFileCommandHandler::class)
        );
    }

    public function testCommandDispatch(): void
    {
        $command = new ImportFileCommand(
            url: 'https://example.com/file.xml',
        );
        $this->commandBus->dispatch($command);

        $this->assertSame($command, $this->messageBus->lastDispatchedCommand());
    }

    /**
     * @throws ClientExceptionInterface
     * @throws ImportFileException
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     * @throws Exception
     */
    public function testHandleSuccess(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn(200);
        $response->method('getContent')
            ->willReturn(file_get_contents(__DIR__ . '/../../../Fixture/resources/yml.xml'));

        $this->httpClient
            ->expects(self::once())
            ->method('request')
            ->willReturn($response);

        ($this->handler)(new ImportFileCommand(url: 'https://example.com/file.xml'));

        $this->assertCount(2, $this->messageBus->getDispatchedMessages());
        $this->assertContainsNotOnlyInstancesOf(
            CreateCategoryCommand::class,
            $this->messageBus->getDispatchedMessages()
        );
        $this->assertContainsNotOnlyInstancesOf(
            CreateProductCommand::class,
            $this->messageBus->getDispatchedMessages()
        );
    }

    /**
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function testHandleFailStatusCode(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn(404);
        $response->method('getContent')
            ->willReturn('');

        $this->httpClient
            ->expects(self::once())
            ->method('request')
            ->willReturn($response);

        $this->expectException(ImportFileException::class);
        $this->expectExceptionMessage(
            'Failed to load file content, response code 404'
        );

        ($this->handler)(new ImportFileCommand(url: 'https://example.com/file.xml'));
    }

    /**
     * @throws TransportExceptionInterface
     * @throws ServerExceptionInterface
     * @throws ImportFileException
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     */
    public function testHandleFailClientException(): void
    {
        $this->httpClient
            ->expects(self::once())
            ->method('request')
            ->willThrowException($this->createMock(TransportExceptionInterface::class));

        $this->expectException(ImportFileException::class);

        ($this->handler)(new ImportFileCommand(url: 'https://example.com/file.xml'));
    }
}
