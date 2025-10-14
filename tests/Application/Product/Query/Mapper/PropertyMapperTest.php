<?php

namespace App\Tests\Application\Product\Query\Mapper;

use App\Application\Product\Query\Mapper\PropertyMapper;
use App\Tests\Fixture\Domain\PropertyFixture;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class PropertyMapperTest extends KernelTestCase
{
    public function testToDto(): void
    {
        $property = PropertyFixture::getOne();

        $mapper = new PropertyMapper();

        $dto = $mapper->toDto($property);

        $this->assertEquals($property->name, $dto->name);
        $this->assertEquals($property->value, $dto->value);
        $this->assertEquals($property->unit, $dto->unit);
    }
}
