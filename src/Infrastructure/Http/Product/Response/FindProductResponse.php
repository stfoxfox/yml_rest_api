<?php

namespace App\Infrastructure\Http\Product\Response;

use App\Application\Product\Query\Dto\ProductDto;
use Symfony\Component\HttpFoundation\JsonResponse;

final class FindProductResponse extends JsonResponse
{
    public function __construct(ProductDto $dto)
    {
        parent::__construct($dto);
    }
}
