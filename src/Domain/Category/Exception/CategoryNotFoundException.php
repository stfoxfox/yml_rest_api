<?php

namespace App\Domain\Category\Exception;

use App\Domain\Shared\Exception\NotFoundExceptionInterface;

class CategoryNotFoundException extends \Exception implements NotFoundExceptionInterface
{

}
