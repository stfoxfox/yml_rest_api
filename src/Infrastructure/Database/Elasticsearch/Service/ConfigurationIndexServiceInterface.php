<?php

namespace App\Infrastructure\Database\Elasticsearch\Service;

interface ConfigurationIndexServiceInterface
{
    public function getIndexName(string $indexType): string;
}
