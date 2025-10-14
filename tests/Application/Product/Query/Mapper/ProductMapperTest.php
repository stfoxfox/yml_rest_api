<?php

namespace App\Tests\Application\Product\Query\Mapper;

use App\Application\Product\Query\Dto\PropertyDto;
use App\Application\Product\Query\Mapper\ProductMapper;
use App\Application\Product\Query\Mapper\PropertyMapper;
use App\Domain\Product\Entity\Product;
use App\Tests\Fixture\Domain\ProductFixture;
use App\Tests\Fixture\Domain\PropertyFixture;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ProductMapperTest extends KernelTestCase
{
    public function testToDto(): void
    {
        $product = ProductFixture::getOne(properties: [PropertyFixture::getOne()]);

        $mapper = new ProductMapper(new PropertyMapper());

        $dto = $mapper->toDto($product);

        $this->assertEquals($product->id, $dto->id);
        $this->assertEquals($product->name, $dto->name);
        $this->assertEquals($product->url, $dto->url);
        $this->assertEquals($product->price, $dto->price);
        $this->assertEquals($product->oldPrice, $dto->oldPrice);
        $this->assertEquals($product->currency, $dto->currency);
        $this->assertEquals($product->images, $dto->images);
        $this->assertEquals($product->categories, $dto->categories);
        $this->assertEquals($product->vendor, $dto->vendor);
        $this->assertEquals($product->vendorCode, $dto->vendorCode);
        $this->assertEquals($product->model, $dto->model);
        $this->assertEquals($product->description, $dto->description);
        $this->assertEquals($product->countryOfOrigin, $dto->countryOfOrigin);

        $this->assertCount(1, $dto->properties);

        $property = $product->properties[0];
        $propertyDto = $dto->properties[0];

        $this->assertInstanceOf(PropertyDto::class, $propertyDto);
        $this->assertEquals($property->name, $propertyDto->name);
        $this->assertEquals($property->value, $propertyDto->value);
        $this->assertEquals($property->unit, $propertyDto->unit);
    }
}
