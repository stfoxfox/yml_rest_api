<?php

namespace App\Domain\Category\Entity;

readonly class Category
{
    public function __construct(
        public int $id,
        public ?int $parentId,
        public string $name,
    ) {
    }
}
