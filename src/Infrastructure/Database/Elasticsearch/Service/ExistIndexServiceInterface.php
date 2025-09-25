<?php

namespace App\Infrastructure\Database\Elasticsearch\Service;

interface ExistIndexServiceInterface
{
    public function exist(string $index): bool;
}
