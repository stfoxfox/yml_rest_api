<?php

namespace App\Infrastructure\Database\Elasticsearch\Service;

use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

readonly class ConfigurationIndexService implements ConfigurationIndexServiceInterface
{
    public function __construct(
        private ParameterBagInterface $parameterBag,
    )
    {
    }

    /**
     * @throws ElasticsearchException
     */
    public function getIndexName(string $indexType): string
    {
        $name = null;

        $indices = $this->parameterBag->get('elasticsearch.indices');
        foreach ($indices as $key => $index) {
            if ($key === $indexType) {
                $name = $index['name'];
            }
        }

        if (is_null($name)) {
            throw new ElasticsearchException("Index for category not found");
        }

        return $name;
    }
}
