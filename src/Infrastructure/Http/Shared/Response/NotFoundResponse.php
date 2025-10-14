<?php

namespace App\Infrastructure\Http\Shared\Response;

use Symfony\Component\HttpFoundation\JsonResponse;

final class NotFoundResponse extends JsonResponse
{
    public function __construct(string $message)
    {
        parent::__construct(['error' => $message], 404);
    }
}
