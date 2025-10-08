<?php

namespace App\Tests;

use App\Application\Command;
use App\Application\MessengerCommandBus;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

class MessageBusTestCase extends KernelTestCase
{
    protected MessageBusInterface $messageBus;

    protected MessengerCommandBus $commandBus;

    protected function setUp(): void
    {
        parent::setUp();

        $this->messageBus = $this->assembleSymfonyMessageBus();
        $this->commandBus = new MessengerCommandBus($this->messageBus);
    }

    private function assembleSymfonyMessageBus(): MessageBusInterface
    {
        return new class implements MessageBusInterface {
            private Command $dispatchedCommand;

            private array $dispatchedMessages = [];

            public function dispatch($message, array $stamps = []): Envelope
            {
                $this->dispatchedCommand = $message;
                $this->dispatchedMessages[] = $message;

                return new Envelope($message);
            }

            public function lastDispatchedCommand(): Command
            {
                return $this->dispatchedCommand;
            }

            public function getDispatchedMessages(): array
            {
                return $this->dispatchedMessages;
            }
        };
    }
}
