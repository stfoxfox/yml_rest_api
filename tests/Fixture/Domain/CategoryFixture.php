<?php

namespace App\Tests\Fixture\Domain;

use App\Domain\Category\Entity\Category;

final class CategoryFixture
{
    public static function getOne(
        ?int $id = null,
        ?int $parentId = null,
        ?string $name = null,
    ): Category {
        return new Category(
            id: $id ?? 1,
            parentId: $parentId,
            name: $name ?? 'Test category',
        );
    }
}
