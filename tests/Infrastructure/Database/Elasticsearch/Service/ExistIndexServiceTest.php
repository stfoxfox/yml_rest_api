<?php

namespace App\Tests\Infrastructure\Database\Elasticsearch\Service;

use App\Infrastructure\Database\Elasticsearch\Client\ElasticsearchClientInterface;
use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use App\Infrastructure\Database\Elasticsearch\Service\ExistIndexService;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ExistIndexServiceTest extends KernelTestCase
{
    private ElasticsearchClientInterface|MockObject $elasticsearchClient;
    private ExistIndexService $existIndexService;

    protected function setUp(): void
    {
        $this->elasticsearchClient = $this->createMock(ElasticsearchClientInterface::class);
        $this->existIndexService = new ExistIndexService($this->elasticsearchClient);

        parent::setUp();
    }

    public function testExists(): void
    {
        $this->elasticsearchClient
            ->expects($this->once())
            ->method('sendRequest')
            ->willReturn(new Response(200, [], json_encode([])));

        $this->assertTrue($this->existIndexService->exist('test'));
    }

    public function testNotExists(): void
    {
        $this->elasticsearchClient
            ->expects($this->once())
            ->method('sendRequest')
            ->willThrowException(new ElasticsearchException('test', 400));

        $this->assertFalse($this->existIndexService->exist('test'));
    }
}
