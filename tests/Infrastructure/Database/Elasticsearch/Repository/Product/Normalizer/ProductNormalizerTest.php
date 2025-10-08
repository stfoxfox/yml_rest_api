<?php

namespace App\Tests\Infrastructure\Database\Elasticsearch\Repository\Product\Normalizer;

use App\Domain\Product\Entity\Product;
use App\Infrastructure\Database\Elasticsearch\Repository\Product\Normalizer\ProductNormalizer;
use App\Tests\Fixture\Domain\ProductFixture;
use App\Tests\Fixture\Domain\PropertyFixture;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ProductNormalizerTest extends KernelTestCase
{
    private ProductNormalizer $productNormalizer;

    protected function setUp(): void
    {
        $this->productNormalizer = self::getContainer()->get(ProductNormalizer::class);

        parent::setUp();
    }

    public function testNormalize(): void
    {
        $normalizerData = $this->productNormalizer->normalize(
            ProductFixture::getOne(
                id: 1,
                name: 'name',
                url: "https://example.com/product",
                price: 100.00,
                oldPrice: 200.00,
                currency: 'RUB',
                images: ['https://example.com/image.jpg'],
                categories: [1],
                vendor: 'Vendor',
                vendorCode: 'vendorCode',
                model: 'model',
                description: 'description',
                countryOfOrigin: 'US',
                properties: [
                    PropertyFixture::getOne(
                        name: 'property',
                        value: 'value',
                        unit: 'unit'
                    ),
                ],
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
        $this->assertArrayHasKey('name', $doc);
        $this->assertArrayHasKey('url', $doc);
        $this->assertArrayHasKey('price', $doc);
        $this->assertArrayHasKey('oldPrice', $doc);
        $this->assertArrayHasKey('currency', $doc);
        $this->assertArrayHasKey('images', $doc);
        $this->assertArrayHasKey('categories', $doc);
        $this->assertArrayHasKey('vendor', $doc);
        $this->assertArrayHasKey('vendorCode', $doc);
        $this->assertArrayHasKey('model', $doc);
        $this->assertArrayHasKey('description', $doc);
        $this->assertArrayHasKey('countryOfOrigin', $doc);
        $this->assertArrayHasKey('properties', $doc);

        $this->assertEquals(1, $doc['id']);
        $this->assertEquals('name', $doc['name']);
        $this->assertEquals('https://example.com/product', $doc['url']);
        $this->assertEquals(100.00, $doc['price']);
        $this->assertEquals(200.00, $doc['oldPrice']);
        $this->assertEquals('RUB', $doc['currency']);
        $this->assertEquals(['https://example.com/image.jpg'], $doc['images']);
        $this->assertEquals([1], $doc['categories']);
        $this->assertEquals('Vendor', $doc['vendor']);
        $this->assertEquals('vendorCode', $doc['vendorCode']);
        $this->assertEquals('model', $doc['model']);
        $this->assertEquals('description', $doc['description']);
        $this->assertEquals('US', $doc['countryOfOrigin']);
        $this->assertIsArray($doc['properties']);
        $this->assertCount(1, $doc['properties']);

        $property = $doc['properties'][0];
        $this->assertIsArray($property);
        $this->assertArrayHasKey('name', $property);
        $this->assertArrayHasKey('value', $property);
        $this->assertArrayHasKey('unit', $property);

        $this->assertEquals('property', $property['name']);
        $this->assertEquals('value', $property['value']);
        $this->assertEquals('unit', $property['unit']);

        $this->assertArrayHasKey('doc_as_upsert', $data);
        $this->assertIsBool($data['doc_as_upsert']);
        $this->assertTrue($data['doc_as_upsert']);
    }

    public function testSupportNormalization(): void
    {
        $this->assertTrue($this->productNormalizer->supportsNormalization(ProductFixture::getOne()));
    }

    public function testGetSupportedTypes(): void
    {
        $result = $this->productNormalizer->getSupportedTypes(null);

        $this->assertIsArray($result);
        $this->assertArrayHasKey(Product::class, $result);
        $this->assertTrue($result[Product::class]);
    }

}
