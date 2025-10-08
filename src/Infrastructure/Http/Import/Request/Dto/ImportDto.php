<?php

namespace App\Infrastructure\Http\Import\Request\Dto;

use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Attributes as OA;

readonly class ImportDto
{
    public function __construct(
        #[Assert\NotNull]
        #[Assert\NotBlank]
        #[Assert\Type('string')]
        #[Assert\Url]
        #[OA\Property(type: 'string', example: "https://example.com/import.xml")]
        public mixed $url
    ) {
    }
}
