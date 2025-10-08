<?php

namespace App\Tests\Domain\Category\Service;

use App\Domain\Category\Exception\CreateCategoryException;
use App\Domain\Category\Repository\CategoryRepositoryInterface;
use App\Domain\Category\Service\CreateCategoryService;
use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use App\Tests\Fixture\Domain\CategoryFixture;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class CreateCategoryServiceTest extends KernelTestCase
{
    private CategoryRepositoryInterface|MockObject $categoryRepository;
    private CreateCategoryService $createCategoryService;

    protected function setUp(): void
    {
        $this->categoryRepository = $this->createMock(CategoryRepositoryInterface::class);

        $this->createCategoryService = new CreateCategoryService($this->categoryRepository);

        parent::setUp();
    }

    /**
     * @throws CreateCategoryException
     */
    public function testCreateCategorySuccess(): void
    {
        $category = CategoryFixture::getOne();

        $this->categoryRepository
            ->expects($this->once())
            ->method('add');


        $this->createCategoryService->create($category);
    }

    public function testCreateCategoryFail(): void
    {
        $category = CategoryFixture::getOne();

        $this->categoryRepository
            ->expects($this->once())
            ->method('add')
            ->willThrowException(new ElasticsearchException('Create category failed'));

        $this->expectException(CreateCategoryException::class);

        $this->createCategoryService->create($category);
    }
}
