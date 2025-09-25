<?php

namespace App\Infrastructure\Database\Elasticsearch\Service;

use App\Infrastructure\Database\Elasticsearch\Client\ElasticsearchClientInterface;

final readonly class CreateIndexService implements CreateIndexServiceInterface
{
    public function __construct(
        private ElasticsearchClientInterface $client
    ) {
    }

    public function create(string $name, string $data): void
    {
        $this->client->sendRequest(
            uri: $name,
            method: 'PUT',
            body: $data,
        );
    }
}
