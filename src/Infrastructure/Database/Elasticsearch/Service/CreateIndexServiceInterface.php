<?php

namespace App\Infrastructure\Database\Elasticsearch\Service;

use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;

interface CreateIndexServiceInterface
{
    /**
     * @param string $name - index name
     * @param string $data - index data (settings, mapping, etc)
     *
     * @return void
     *
     * @throws ElasticsearchException
     */
    public function create(string $name, string $data): void;
}
