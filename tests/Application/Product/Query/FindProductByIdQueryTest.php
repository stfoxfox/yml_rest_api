<?php

namespace App\Tests\Application\Product\Query;

use App\Application\Product\Query\FindProductByIdQuery;
use App\Application\Product\Query\FindProductByIdQueryHandler;
use App\Application\Product\Query\Mapper\ProductMapper;
use App\Application\Query;
use App\Application\QueryHandler;
use App\Domain\Product\Exception\ProductNotFoundException;
use App\Domain\Product\Service\FindProductServiceInterface;
use App\Infrastructure\Http\Product\Response\Dto\PropertyDto;
use App\Tests\Fixture\Domain\ProductFixture;
use App\Tests\Fixture\Domain\PropertyFixture;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class FindProductByIdQueryTest extends KernelTestCase
{
    private FindProductServiceInterface|MockObject $findProductServiceMock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->findProductServiceMock = $this->createMock(FindProductServiceInterface::class);
    }

    public function testCommandInstanceOf(): void
    {
        $this->assertInstanceOf(
            Query::class,
            new FindProductByIdQuery(
                id: 1
            )
        );
        $this->assertInstanceOf(
            QueryHandler::class,
            $this->getContainer()->get(FindProductByIdQueryHandler::class)
        );
    }

    public function testHandleSuccess(): void
    {
        $product = ProductFixture::getOne(properties: [PropertyFixture::getOne()]);
        $this->findProductServiceMock
            ->expects($this->once())
            ->method('findOneById')
            ->willReturn($product);

        $dto = new FindProductByIdQueryHandler(
            $this->findProductServiceMock,
            $this->getContainer()->get(ProductMapper::class)
        )(
            new FindProductByIdQuery(id: 1)
        );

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

    public function testHandleException(): void
    {
        $this->findProductServiceMock
            ->expects($this->once())
            ->method('findOneById')
            ->willThrowException(new ProductNotFoundException());

        $this->expectException(ProductNotFoundException::class);

        new FindProductByIdQueryHandler(
            $this->findProductServiceMock,
            $this->getContainer()->get(ProductMapper::class)
        )(
            new FindProductByIdQuery(id: 1)
        );
    }
}
