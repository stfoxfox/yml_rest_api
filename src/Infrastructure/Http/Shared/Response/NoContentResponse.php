<?php

namespace App\Infrastructure\Http\Shared\Response;

use Symfony\Component\HttpFoundation\JsonResponse;

final class NoContentResponse extends JsonResponse
{
    public function __construct()
    {
        parent::__construct(status: self::HTTP_NO_CONTENT);
    }
}
