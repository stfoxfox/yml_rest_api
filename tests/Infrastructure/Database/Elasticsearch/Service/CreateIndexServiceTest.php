<?php

namespace App\Tests\Infrastructure\Database\Elasticsearch\Service;

use App\Infrastructure\Database\Elasticsearch\Client\ElasticsearchClientInterface;
use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use App\Infrastructure\Database\Elasticsearch\Service\CreateIndexService;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class CreateIndexServiceTest extends KernelTestCase
{
    private ElasticsearchClientInterface|MockObject $elasticsearchClient;
    private CreateIndexService $createIndexService;


    protected function setUp(): void
    {
        $this->elasticsearchClient = $this->createMock(ElasticsearchClientInterface::class);

        $this->createIndexService = new CreateIndexService($this->elasticsearchClient);

        parent::setUp();
    }

    public function testCreateSuccess(): void
    {
        $this->elasticsearchClient
            ->expects($this->once())
            ->method('sendRequest')
            ->willReturn(new Response(200, [], json_encode(['result' => true])));

        $this->createIndexService->create('test', json_encode(['test' => true]));
    }

    public function testCreateFail(): void
    {
        $this->elasticsearchClient
            ->expects($this->once())
            ->method('sendRequest')
            ->willThrowException(new ElasticsearchException('error', 400));

        $this->expectException(ElasticsearchException::class);
        $this->expectExceptionMessage('error');
        $this->expectExceptionCode(400);

        $this->createIndexService->create('test', json_encode(['test' => true]));
    }
}
