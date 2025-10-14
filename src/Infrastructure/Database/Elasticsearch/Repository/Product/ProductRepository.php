<?php

namespace App\Infrastructure\Database\Elasticsearch\Repository\Product;

use App\Domain\Product\Entity\Product;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Infrastructure\Database\Elasticsearch\Client\ElasticsearchClientInterface;
use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use App\Infrastructure\Database\Elasticsearch\Service\ConfigurationIndexServiceInterface;
use Symfony\Component\Serializer\SerializerInterface;

readonly class ProductRepository implements ProductRepositoryInterface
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
    public function add(Product $product): void
    {
        $this->client->sendRequest(
            sprintf("%s/_update/%d", $this->configurationIndexService->getIndexName('product'), $product->id),
            'POST',
            $this->serializer->normalize($product)
        );
    }

    public function findById(int $id): ?Product
    {
        $result = json_decode(
            $this->client->sendRequest(
                sprintf("%s/_search", $this->configurationIndexService->getIndexName('product')),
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
            type: Product::class,
            context: [
                'source' => 'elasticsearch',
            ]
        );
    }
}
