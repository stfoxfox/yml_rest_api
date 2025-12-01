<?php

namespace App\Infrastructure\Database\Elasticsearch\Repository\Category;

use App\Domain\Category\Entity\Category;
use App\Domain\Category\Repository\CategoryRepositoryInterface;
use App\Infrastructure\Database\Elasticsearch\Client\ElasticsearchClientInterface;
use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use App\Infrastructure\Database\Elasticsearch\Service\ConfigurationIndexServiceInterface;
use Symfony\Component\Serializer\SerializerInterface;

readonly class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(
        private ElasticsearchClientInterface $client,
        private ConfigurationIndexServiceInterface $configurationIndexService,
        private SerializerInterface $serializer,
    ) {
    }

    /**
     * @throws ElasticsearchException
     */
    public function add(Category $category): void
    {
        $this->client->sendRequest(
            sprintf(
                "%s/_update/%d",
                $this->configurationIndexService->getIndexName('category'),
                $category->id
            ),
            'POST',
            $this->serializer->normalize($category)
        );
    }

    public function findOneById(int $id): ?Category
    {
        $result = json_decode(
            $this->client->sendRequest(
                sprintf("%s/_search", $this->configurationIndexService->getIndexName('category')),
                'GET',
                json_encode([
                    'query' => [
                        'term' => [
                            'id' => $id,
                        ],
                    ],
                    'size' => 1,
                ])
            )->getBody()->getContents(),
            true
        );

        if (!isset($result['hits']['hits'][0])) {
            return null;
        }

        return $this->serializer->denormalize(
            data: $result['hits']['hits'][0],
            type: Category::class,
            context: [
                'source' => 'elasticsearch',
            ]
        );
    }
}
