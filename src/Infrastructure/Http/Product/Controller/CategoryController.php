<?php

namespace App\Infrastructure\Http\Product\Controller;

use App\Application\QueryBus;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class CategoryController extends AbstractController
{
    public function __construct(
        private readonly QueryBus $queryBus
    )
    {
    }

    public function one(int $id) {

    }
}
