<?php

namespace App\Tests\Domain\Category\Entity;

use App\Domain\Category\Entity\Category;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class CategoryTest extends KernelTestCase
{
    public function testCreate(): void
    {
        $category = new Category(
            id: 1,
            parentId: null,
            name: "test",
        );

        $this->assertEquals(1, $category->id);
        $this->assertNull($category->parentId);
        $this->assertEquals('test', $category->name);
    }
}
