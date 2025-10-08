<?php

namespace App\Tests\Domain\Product\Entity;

use App\Domain\Product\Entity\Embedded\Property;
use App\Domain\Product\Entity\Product;
use App\Tests\Fixture\Domain\ProductFixture;
use App\Tests\Fixture\Domain\PropertyFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ProductTest extends KernelTestCase
{
    public function testCreate(): void
    {
        $product = new Product(
            id: 1,
            name: null,
            url: 'https://example.com/product',
            price: 100.00,
            oldPrice: null,
            currency: 'EUR',
            images: ['https://example.com/image.jpg'],
            categories: [1],
            vendor: 'Test vendor',
            vendorCode: 'vendor_code',
            model: 'Test model',
            description: 'Test description',
            countryOfOrigin: 'US',
            properties: [PropertyFixture::getOne()]
        );

        $this->assertEquals(1, $product->id);
        $this->assertEquals('https://example.com/product', $product->url);
        $this->assertEquals(100.00, $product->price);
        $this->assertNull($product->oldPrice);
        $this->assertEquals('EUR', $product->currency);
        $this->assertEquals(['https://example.com/image.jpg'], $product->images);
        $this->assertEquals([1], $product->categories);
        $this->assertEquals('Test vendor', $product->vendor);
        $this->assertEquals('vendor_code', $product->vendorCode);
        $this->assertEquals('Test model', $product->model);
        $this->assertEquals('Test description', $product->description);
        $this->assertEquals('US', $product->countryOfOrigin);
        $this->assertCount(1, $product->properties);
        $this->assertInstanceOf(Property::class, $product->properties[0]);
    }

    #[TestDox(text: 'Get product name $testName')]
    #[DataProvider(methodName: "productDataProvider")]
    public function testGetName(string $testName, Product $product, string $result): void
    {
        $this->assertEquals($result, $product->getName());
    }

    public static function productDataProvider(): \Generator
    {
        yield [
            'Product without name',
            ProductFixture::getOne(name: null, vendor: "Vendor", model: "Test model"),
            "Vendor Test model",
        ];
        yield [
            'Product with name',
            ProductFixture::getOne(name: "Product name", vendor: "Vendor", model: "Test model"),
            "Product name",
        ];
    }
}
