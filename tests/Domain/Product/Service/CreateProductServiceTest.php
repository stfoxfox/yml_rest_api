<?php

namespace App\Tests\Domain\Product\Service;

use App\Domain\Product\Exception\CreateProductException;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Domain\Product\Service\CreateProductService;
use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use App\Tests\Fixture\Domain\ProductFixture;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class CreateProductServiceTest extends KernelTestCase
{
    private CreateProductService $createProductService;
    private ProductRepositoryInterface|MockObject $productRepository;

    protected function setUp(): void
    {
        $this->productRepository = $this->createMock(ProductRepositoryInterface::class);
        $this->createProductService = new CreateProductService($this->productRepository);

        parent::setUp();
    }

    /**
     * @throws CreateProductException
     */
    public function testCreateSuccess(): void
    {
        $product = ProductFixture::getOne();

        $this->productRepository
            ->expects($this->once())
            ->method('add');

        $this->createProductService->create($product);
    }

    public function testCreateFail(): void
    {
        $product = ProductFixture::getOne();

        $this->productRepository
            ->expects($this->once())
            ->method('add')
            ->willThrowException(new ElasticsearchException('Create product failed'));

        $this->expectException(CreateProductException::class);

        $this->createProductService->create($product);
    }
}
