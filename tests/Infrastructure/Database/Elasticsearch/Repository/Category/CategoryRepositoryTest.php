<?php

namespace App\Tests\Infrastructure\Database\Elasticsearch\Repository\Category;

use App\Infrastructure\Database\Elasticsearch\Client\ElasticsearchClientInterface;
use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use App\Infrastructure\Database\Elasticsearch\Repository\Category\CategoryRepository;
use App\Infrastructure\Database\Elasticsearch\Service\ConfigurationIndexServiceInterface;
use App\Tests\Fixture\Domain\CategoryFixture;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Serializer\SerializerInterface;

class CategoryRepositoryTest extends KernelTestCase
{
    private ConfigurationIndexServiceInterface|MockObject $configurationIndexService;
    private ElasticsearchClientInterface|MockObject $elasticsearchClient;
    private CategoryRepository $categoryRepository;

    public function setUp(): void
    {
        $this->configurationIndexService = $this->createMock(ConfigurationIndexServiceInterface::class);
        $this->elasticsearchClient = $this->createMock(ElasticsearchClientInterface::class);

        $this->categoryRepository = new CategoryRepository(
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
            ->willReturn('category');

        $this->elasticsearchClient
            ->expects($this->once())
            ->method('sendRequest');

        $this->categoryRepository->add(CategoryFixture::getOne());
    }

    public function testAddFailConfigurationService(): void
    {
        $this->configurationIndexService
            ->expects($this->once())
            ->method('getIndexName')
            ->willThrowException(new ElasticsearchException());

        $this->expectException(ElasticsearchException::class);

        $this->categoryRepository->add(CategoryFixture::getOne());
    }

    public function testAddFailElasticsearchClient(): void
    {
        $this->configurationIndexService
            ->expects($this->once())
            ->method('getIndexName')
            ->willReturn('category');

        $this->elasticsearchClient
            ->expects($this->once())
            ->method('sendRequest')
            ->willThrowException(new ElasticsearchException());

        $this->expectException(ElasticsearchException::class);

        $this->categoryRepository->add(CategoryFixture::getOne());
    }
}
