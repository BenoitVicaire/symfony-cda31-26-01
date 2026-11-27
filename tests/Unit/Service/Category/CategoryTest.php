<?php

namespace App\Tests\Unit\Service\Category;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use App\Service\CategoryService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

class CategoryTest extends TestCase{
	public function testGetCategoriesWhenThereIsTwoCategories():void
	{
		// Arrange
		$roman = (new Category())->setName('Roman');
		$sf = (new Category())->setName('Science-fiction');

		$repository = $this->createStub(CategoryRepository::class);
		$repository->method('findAll')->willReturn([$roman, $sf]);
		$em = $this->createStub(EntityManagerInterface::class);
		$service = new CategoryService($repository, $em);

		// Act
		$actual = $service->getCategories();

		// Assert
		self::assertCount(2, $actual);
		self::assertSame([$roman, $sf], $actual);
	}

	public function testGetCategoriesReturnEmptyArray():void
	{
		// Arrange 

		$repository = $this->createStub(CategoryRepository::class);
		$repository->method('findAll')->willReturn([]);
		$em = $this->createStub(EntityManagerInterface::class);
		$service = new CategoryService($repository, $em);

		// Act
		$actual = $service->getCategories();

		// Assert
		self::assertCount(0, $actual);
		self::assertSame([], $actual);
	}
}