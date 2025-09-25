<?php

declare(strict_types=1);

namespace App\Application;

use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Envelope;

final class MessengerCommandBus implements CommandBus
{
    private MessageBusInterface $commandBus;

    public function __construct(MessageBusInterface $commandBus)
    {
        $this->commandBus = $commandBus;
    }

    /**
     * @throws ExceptionInterface
     */
    public function dispatch(Command $command): Envelope
    {
        return $this->commandBus->dispatch($command);
    }
}
