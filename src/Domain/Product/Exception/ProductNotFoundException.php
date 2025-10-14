<?php

namespace App\Domain\Product\Exception;

use App\Domain\Shared\Exception\NotFoundExceptionInterface;

class ProductNotFoundException extends \Exception implements NotFoundExceptionInterface
{

}
