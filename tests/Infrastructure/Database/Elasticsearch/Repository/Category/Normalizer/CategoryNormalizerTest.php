<?php

namespace App\Tests\Infrastructure\Database\Elasticsearch\Repository\Category\Normalizer;

use App\Domain\Category\Entity\Category;
use App\Infrastructure\Database\Elasticsearch\Repository\Category\Normalizer\CategoryNormalizer;
use App\Tests\Fixture\Domain\CategoryFixture;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class CategoryNormalizerTest extends KernelTestCase
{
    private CategoryNormalizer $categoryNormalizer;

    protected function setUp(): void
    {
        $this->categoryNormalizer = self::getContainer()->get(CategoryNormalizer::class);
        parent::setUp();
    }

    public function testNormalize(): void
    {
        $normalizerData = $this->categoryNormalizer->normalize(
            CategoryFixture::getOne(
                id: 1,
                parentId: 2,
                name: 'category',
            )
        );

        $this->assertIsString($normalizerData);

        $data = json_decode($normalizerData, true);

        $this->assertIsArray($data);
        $this->assertArrayHasKey('doc', $data);
        $this->assertArrayHasKey('doc_as_upsert', $data);

        $doc = $data['doc'];
        $this->assertIsArray($doc);
        $this->assertArrayHasKey('id', $doc);
        $this->assertArrayHasKey('parentId', $doc);
        $this->assertArrayHasKey('name', $doc);

        $this->assertEquals(1, $doc['id']);
        $this->assertEquals(2, $doc['parentId']);
        $this->assertEquals('category', $doc['name']);

        $this->assertIsBool($data['doc_as_upsert']);
        $this->assertTrue($data['doc_as_upsert']);
    }

    public function testSupportsNormalization(): void
    {
        $this->assertTrue($this->categoryNormalizer->supportsNormalization(CategoryFixture::getOne()));
    }

    public function testGetSupportedTypes(): void
    {
        $result = $this->categoryNormalizer->getSupportedTypes(null);

        $this->assertIsArray($result);
        $this->assertArrayHasKey(Category::class, $result);
        $this->assertTrue($result[Category::class]);
    }
}
