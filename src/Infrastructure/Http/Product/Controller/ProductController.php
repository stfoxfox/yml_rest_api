<?php

namespace App\Infrastructure\Http\Product\Controller;

use App\Application\Product\Query\FindProductByIdQuery;
use App\Application\QueryBus;
use App\Infrastructure\Http\Product\Response\Dto\ProductDto;
use App\Infrastructure\Http\Product\Response\FindProductResponse;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    public function __construct(
        private readonly QueryBus $queryBus
    ) {
    }

    #[OA\Tag("Product")]
    #[OA\Get(
        description: "Get product by id",
        parameters: [
            new OA\Parameter(name: 'id', description: "Product id", in: 'path'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Success',
                content: new Model(type: ProductDto::class)
            ),
            new OA\Response(
                response: 404,
                description: 'Not Found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', description: 'Error message', type: 'string'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    #[Route("/api/v1/product/{id}", methods: ['GET'])]
    public function one(int $id): FindProductResponse
    {
        return new FindProductResponse(
            $this->queryBus->handle(new FindProductByIdQuery($id))
        );
    }
}
