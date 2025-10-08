<?php

namespace App\Infrastructure\Http\Import\Request\Dto;

use Symfony\Component\Validator\Constraints as Assert;

readonly class ImportDto
{
    public function __construct(
        #[Assert\NotNull]
        #[Assert\NotBlank]
        #[Assert\Type('string')]
        #[Assert\Url]
        public mixed $url
    ) {
    }
}
