<?php

namespace App\Infrastructure\Database\Elasticsearch\Client;

use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Message\ResponseInterface;
use Throwable;

final class ElasticsearchClient implements ElasticsearchClientInterface
{
    private Client $client;

    public function __construct(
        private readonly string $host,
        private readonly string $user,
        private readonly string $password,
    ) {
        $this->client = new Client([
            'timeout' => 60,
            'base_uri' => $this->host,
        ]);
    }

    /**
     * @throws ElasticsearchException
     */
    public function sendRequest(string $uri, string $method, string $body): ResponseInterface
    {
        try {
            return $this->client->send(
                new Request(
                    $method,
                    $uri,
                    [
                        'headers' => [
                            'Accept' => 'application/json',
                        ],
                        'auth' => [
                            $this->user,
                            $this->password,
                        ],
                        'json' => $body,
                    ]
                )
            );
        } catch (ClientException $exception) {
            throw new ElasticsearchException(
                $exception->getResponse()->getBody()->getContents(),
                $exception->getResponse()->getStatusCode(),
                $exception
            );
        } catch (Throwable $exception) {
            throw new ElasticsearchException(
                sprintf("Elasticsearch error: %s", $exception->getMessage()),
                $exception->getCode(),
                $exception
            );
        }
    }
}
