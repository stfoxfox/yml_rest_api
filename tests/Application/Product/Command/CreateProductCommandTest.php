<?php

namespace App\Tests\Application\Product\Command;

use App\Application\Command;
use App\Application\CommandHandler;
use App\Application\Product\Command\CreateProductCommand;
use App\Application\Product\Command\CreateProductCommandHandler;
use App\Domain\Product\Exception\CreateProductException;
use App\Domain\Product\Service\CreateProductServiceInterface;
use App\Tests\Fixture\Domain\ProductFixture;
use App\Tests\MessageBusTestCase;
use PHPUnit\Framework\MockObject\MockObject;

class CreateProductCommandTest extends MessageBusTestCase
{
    private CreateProductServiceInterface|MockObject $createProductService;

    protected function setUp(): void
    {
        $this->createProductService = $this->createMock(CreateProductServiceInterface::class);

        parent::setUp();
    }

    public function testCommandInstanceOf(): void
    {
        $this->assertInstanceOf(
            Command::class,
            new CreateProductCommand(
                product: ProductFixture::getOne()
            )
        );
        $this->assertInstanceOf(
            CommandHandler::class,
            $this->getContainer()->get(CreateProductCommandHandler::class)
        );
    }

    public function testCommandDispatch(): void
    {
        $command = new CreateProductCommand(
            product: ProductFixture::getOne()
        );
        $this->commandBus->dispatch($command);

        $this->assertSame($command, $this->messageBus->lastDispatchedCommand());
    }

    public function testHandleSuccess(): void
    {
        $this->createProductService
            ->expects($this->once())
            ->method('create');

        new CreateProductCommandHandler($this->createProductService)(new CreateProductCommand(
            product: ProductFixture::getOne()
        ));
    }

    public function testHandleException(): void
    {
        $this->createProductService
            ->expects($this->once())
            ->method('create')
            ->willThrowException(new CreateProductException('Create product failed'));

        $this->expectException(CreateProductException::class);

        new CreateProductCommandHandler($this->createProductService)(new CreateProductCommand(
            product: ProductFixture::getOne()
        ));
    }
}
