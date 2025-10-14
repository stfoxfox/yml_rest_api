<?php

namespace App\Tests\Infrastructure\Http\Product;

use App\Application\QueryBus;
use App\Tests\Fixture\Application\Product\ProductDtoFixture;
use App\Tests\Fixture\Application\Product\PropertyDtoFixture;
use App\Tests\HttpTestCase;
use PHPUnit\Framework\MockObject\MockObject;

class ProductController extends HttpTestCase
{
    private QueryBus|MockObject $queryBusMock;
    protected function setUp(): void
    {
        parent::setUp();

        $this->queryBusMock = $this->createMock(QueryBus::class);
    }

    public function testOne(): void
    {
        $dto = ProductDtoFixture::getOne(properties: [PropertyDtoFixture::getOne()]);

        $this->queryBusMock
            ->expects($this->once())
            ->method('handle')
            ->willReturn($dto);

        $this->getContainer()->set(QueryBus::class, $this->queryBusMock);

        $this->client->request('GET', '/api/v1/product/1');

        $this->assertResponseStatusCodeSame(200);
        $this->assertResponseHeaderSame('content-type', 'application/json');

        $data = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertIsArray($data);
        $this->assertArrayHasKey('id', $data);
        $this->assertArrayHasKey('name', $data);
        $this->assertArrayHasKey('url', $data);
        $this->assertArrayHasKey('price', $data);
        $this->assertArrayHasKey('oldPrice', $data);
        $this->assertArrayHasKey('currency', $data);
        $this->assertArrayHasKey('images', $data);
        $this->assertArrayHasKey('categories', $data);
        $this->assertArrayHasKey('vendor', $data);
        $this->assertArrayHasKey('vendorCode', $data);
        $this->assertArrayHasKey('description', $data);
        $this->assertArrayHasKey('countryOfOrigin', $data);
        $this->assertArrayHasKey('properties', $data);

        $this->assertEquals($dto->id, $data['id']);
        $this->assertEquals($dto->name, $data['name']);
        $this->assertEquals($dto->url, $data['url']);
        $this->assertEquals($dto->price, $data['price']);
        $this->assertEquals($dto->oldPrice, $data['oldPrice']);
        $this->assertEquals($dto->currency, $data['currency']);
        $this->assertEquals($dto->images, $data['images']);
        $this->assertEquals($dto->categories, $data['categories']);
        $this->assertEquals($dto->vendor, $data['vendor']);
        $this->assertEquals($dto->vendorCode, $data['vendorCode']);
        $this->assertEquals($dto->description, $data['description']);
        $this->assertEquals($dto->countryOfOrigin, $data['countryOfOrigin']);

        $this->assertCount(1, $data['properties']);
        $this->assertCount(1, $dto->properties);

        $property = $data['properties'][0];
        $propertyDto = $dto->properties[0];

        $this->assertIsArray($property);
        $this->assertArrayHasKey('name', $property);
        $this->assertArrayHasKey('value', $property);
        $this->assertArrayHasKey('unit', $property);

        $this->assertEquals($propertyDto->name, $property['name']);
        $this->assertEquals($propertyDto->value, $property['value']);
        $this->assertEquals($propertyDto->unit, $property['unit']);
    }
}
