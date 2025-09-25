<?php

namespace App\Infrastructure\Database\Elasticsearch\Client;

interface ElasticsearchClientInterface
{
    public function sendRequest(string $uri, string $method, string $body = '');
}
