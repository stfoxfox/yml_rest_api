<?php

namespace App\Tests\Infrastructure\Database\Elasticsearch\Repository\Product;

use App\Infrastructure\Database\Elasticsearch\Client\ElasticsearchClientInterface;
use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use App\Infrastructure\Database\Elasticsearch\Repository\Product\ProductRepository;
use App\Infrastructure\Database\Elasticsearch\Service\ConfigurationIndexServiceInterface;
use App\Tests\Fixture\Domain\ProductFixture;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Serializer\SerializerInterface;

class ProductRepositoryTest extends KernelTestCase
{
    private ConfigurationIndexServiceInterface|MockObject $configurationIndexService;
    private ElasticsearchClientInterface|MockObject $elasticsearchClient;
    private ProductRepository $productRepository;

    protected function setUp(): void
    {
        $this->configurationIndexService = $this->createMock(ConfigurationIndexServiceInterface::class);
        $this->elasticsearchClient = $this->createMock(ElasticsearchClientInterface::class);

        $this->productRepository = new ProductRepository(
            client: $this->elasticsearchClient,
            configurationIndexService: $this->configurationIndexService,
            serializer: $this->getContainer()->get(SerializerInterface::class)
        );

        parent::setUp();
    }

    /**
     * @throws ElasticsearchException
     */
    public function testAddSuccess(): void
    {
        $this->configurationIndexService
            ->expects($this->once())
            ->method('getIndexName')
            ->willReturn('product');

        $this->elasticsearchClient
            ->expects($this->once())
            ->method('sendRequest');

        $this->productRepository->add(ProductFixture::getOne());
    }

    public function testAddFailConfigurationService(): void
    {
        $this->configurationIndexService
            ->expects($this->once())
            ->method('getIndexName')
            ->willThrowException(new ElasticsearchException());

        $this->expectException(ElasticsearchException::class);

        $this->productRepository->add(ProductFixture::getOne());
    }

    public function testAddFailElasticsearchClient(): void
    {
        $this->configurationIndexService
            ->expects($this->once())
            ->method('getIndexName')
            ->willReturn('product');

        $this->elasticsearchClient
            ->expects($this->once())
            ->method('sendRequest')
            ->willThrowException(new ElasticsearchException());

        $this->expectException(ElasticsearchException::class);

        $this->productRepository->add(ProductFixture::getOne());
    }
}
