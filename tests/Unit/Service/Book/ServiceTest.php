<?php

namespace App\Tests\Unit\Service\Book;

use App\Entity\Book;
use App\Service\BookService;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

class ServiceTest extends TestCase{
	private Book $book;
	private BookRepository&Stub $repository;
	private BookService $service;

	protected function setUp(): void
	{
		$this->book = (new Book())->setTitle('Dune');
		$this->repository = $this->createStub(BookRepository::class);
		$em = $this->createStub(EntityManagerInterface::class);
		$this->service = new BookService($this->repository, $em);
	}

	public function testGetBookByIdReturnsSameInstanceAsRepository():void
	{
		// Arrange
		$this->repository->method('find')->willReturn($this->book);

		// Act
		$actual = $this->service->getBookById(42);

		// Assert
		self::assertSame($this->book, $actual);
	}

	public function testGetBookByIdReturnsNullWhenBookNotFound():void
	{
		// Arrange
		$this->repository->method('find')->willReturn(null);

		// Act
		$actual = $this->service->getBookById(404);

		// Assert
		self::assertNull($actual);
	}
}