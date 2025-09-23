<?php

namespace App\Tests\Infrastructure\Database\Elasticsearch\Client;

use App\Infrastructure\Database\Elasticsearch\Client\ElasticsearchClient;
use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\MockObject\MockObject;
use ReflectionClass;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ElasticsearchClientTest extends KernelTestCase
{
    private ElasticsearchClient $elasticsearchClient;
    private Client|MockObject $mockedClient;

    protected function setUp(): void
    {
        $this->mockedClient = $this->createMock(Client::class);

        $this->elasticsearchClient = new ElasticsearchClient(
            host: 'http://test_host',
            user: 'test_user',
            password: 'test_password',
        );

        $reflection = new ReflectionClass(ElasticsearchClient::class);
        $clientProperty = $reflection->getProperty('client');
        $clientProperty->setAccessible(true);
        $clientProperty->setValue($this->elasticsearchClient, $this->mockedClient);

        parent::setUp();
    }

    public function testSendRequestSuccess(): void
    {
        $expectedResponse = new Response(200, [], json_encode(['result' => true]));

        $this->mockedClient
            ->expects($this->once())
            ->method('send')
            ->willReturn($expectedResponse);

        $response = $this->elasticsearchClient->sendRequest(
            uri: 'test',
            method: 'GET',
            body: json_encode(['request' => true])
        );

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(json_encode(['result' => true]), $response->getBody()->getContents());
    }

    public function testSendRequestClientException(): void
    {
        $expectedResponse = new Response(400, [], json_encode(['result' => false]));

        $badRequestException = new ClientException(
            'Bad request',
            new Request('/', 'GET'),
            $expectedResponse
        );

        $this->mockedClient
            ->expects($this->once())
            ->method('send')
            ->willThrowException($badRequestException);

        $this->expectException(ElasticsearchException::class);
        $this->expectExceptionCode(400);
        $this->expectExceptionMessage(json_encode(['result' => false]));

        $this->elasticsearchClient->sendRequest(
            uri: 'test',
            method: 'GET',
            body: json_encode(['request' => true])
        );
    }

    public function testSendRequestRuntimeException(): void
    {
        $this->mockedClient
            ->expects($this->once())
            ->method('send')
            ->willThrowException(new \RuntimeException("Test message", 0));

        $this->expectException(ElasticsearchException::class);
        $this->expectExceptionCode(0);
        $this->expectExceptionMessage('Test message');

        $this->elasticsearchClient->sendRequest(
            uri: 'test',
            method: 'GET',
            body: json_encode(['request' => true])
        );
    }
}
