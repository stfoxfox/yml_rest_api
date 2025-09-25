<?php

namespace App\Infrastructure\Database\Elasticsearch\Service;

use App\Infrastructure\Database\Elasticsearch\Client\ElasticsearchClientInterface;
use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;

final readonly class ExistIndexService implements ExistIndexServiceInterface
{
    public function __construct(
        private ElasticsearchClientInterface $client
    ) {
    }

    public function exist(string $index): bool
    {
        try {
            $this->client->sendRequest(
                uri: $index,
                method: 'GET',
            );

            return true;
        } catch (ElasticsearchException $exception) {
            return false;
        }
    }
}
