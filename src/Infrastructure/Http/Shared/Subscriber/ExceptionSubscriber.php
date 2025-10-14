<?php

namespace App\Infrastructure\Http\Shared\Subscriber;

use App\Domain\Shared\Exception\NotFoundExceptionInterface;
use App\Infrastructure\Http\Shared\Response\NotFoundResponse;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\Messenger\Exception\HandlerFailedException;

readonly class ExceptionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            ExceptionEvent::class => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();
        if ($exception instanceof HandlerFailedException) {
            $exception = $exception->getPrevious();
        }

        if ($exception instanceof NotFoundExceptionInterface) {
            $response = new NotFoundResponse($exception->getMessage());
        } else {
            $response = new JsonResponse(['error' => $exception->getMessage()], 500);
        }

        $event->setResponse($response);
    }
}
