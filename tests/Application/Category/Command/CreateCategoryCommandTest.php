<?php

namespace App\Tests\Application\Category\Command;

use App\Application\Category\Command\CreateCategoryCommand;
use App\Application\Category\Command\CreateCategoryCommandHandler;
use App\Application\Command;
use App\Application\CommandHandler;
use App\Domain\Category\Exception\CreateCategoryException;
use App\Domain\Category\Service\CreateCategoryServiceInterface;
use App\Tests\Fixture\Domain\CategoryFixture;
use App\Tests\MessageBusTestCase;
use PHPUnit\Framework\MockObject\MockObject;

class CreateCategoryCommandTest extends MessageBusTestCase
{
    private CreateCategoryServiceInterface|MockObject $createCategoryService;

    protected function setUp(): void
    {
        $this->createCategoryService = $this->createMock(CreateCategoryServiceInterface::class);

        parent::setUp();
    }

    public function testCommandInstanceOf(): void
    {
        $this->assertInstanceOf(
            Command::class,
            new CreateCategoryCommand(
                category: CategoryFixture::getOne()
            )
        );
        $this->assertInstanceOf(
            CommandHandler::class,
            $this->getContainer()->get(CreateCategoryCommandHandler::class)
        );
    }

    public function testCommandDispatch(): void
    {
        $command = new CreateCategoryCommand(
            category: CategoryFixture::getOne()
        );
        $this->commandBus->dispatch($command);

        $this->assertSame($command, $this->messageBus->lastDispatchedCommand());
    }

    /**
     * @throws CreateCategoryException
     */
    public function testHandleSuccess(): void
    {
        $this->createCategoryService
            ->expects($this->once())
            ->method('create');

        new CreateCategoryCommandHandler($this->createCategoryService)(
            new CreateCategoryCommand(
                category: CategoryFixture::getOne()
            )
        );
    }

    public function testHandleException(): void
    {
        $this->createCategoryService
            ->expects($this->once())
            ->method('create')
            ->willThrowException(new CreateCategoryException('Create category failed'));

        $this->expectException(CreateCategoryException::class);

        new CreateCategoryCommandHandler($this->createCategoryService)(
            new CreateCategoryCommand(
                category: CategoryFixture::getOne()
            )
        );
    }
}
