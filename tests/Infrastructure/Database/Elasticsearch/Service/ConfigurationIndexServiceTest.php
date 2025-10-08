<?php

namespace App\Tests\Infrastructure\Database\Elasticsearch\Service;

use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use App\Infrastructure\Database\Elasticsearch\Service\ConfigurationIndexService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class ConfigurationIndexServiceTest extends KernelTestCase
{
    private ParameterBagInterface|MockObject $parameterBag;
    private ConfigurationIndexService $configurationIndexService;

    protected function setUp(): void
    {
        $this->parameterBag = $this->createMock(ParameterBagInterface::class);

        $this->configurationIndexService = new ConfigurationIndexService($this->parameterBag);

        parent::setUp();
    }

    public function testGetIndexName(): void
    {
        $this->parameterBag
            ->expects(self::once())
            ->method('get')
            ->with('elasticsearch.indices')
            ->willReturn([
                'category' => [
                    'name' => 'category_index',
                    'settings' => 'test.json',
                ],
            ]);

        $name = $this->configurationIndexService->getIndexName('category');

        $this->assertEquals('category_index', $name);
    }

    public function testGetIndexNameNotFound(): void
    {
        $this->parameterBag
            ->expects(self::once())
            ->method('get')
            ->with('elasticsearch.indices')
            ->willReturn([]);

        $this->expectException(ElasticsearchException::class);

        $this->configurationIndexService->getIndexName('category');
    }
}
