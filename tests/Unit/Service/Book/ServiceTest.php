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

	public function testSaveBookPersistsAndFlushes(): void
	{
		// Arrange
		// Créer une instance de la classe Book
		$book = new Book();

		// Créer un faux repo virtuel qui possède les même methodes mais qui n'interagit pas avec la DB
		$repository = $this->createStub(BookRepository::class);

		// Créer un faux EntityManager qui possède les même methodes mais n'interagit pas avec la DB
		$entityManager = $this->createMock(EntityManagerInterface::class);

		// On instancie BookService en le branchant a nos faux repo et EM
		$service = new BookService($repository, $entityManager);

		// On déclare qu'on attend a ce que persist soit appellée une fois avec pour param $book
		$entityManager->expects($this->once())
			->method('persist')
			->with($this->identicalTo($book));
		// On déclare qu'on attend a ce que flush soit appellée une seule fois.
		$entityManager->expects($this->once())
			->method('flush');

		// Act
		// On execute la méthode saveBook 
		$service->saveBook($book);
	}
}