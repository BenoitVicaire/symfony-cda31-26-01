<?php

namespace App\Service;

use App\DTO\DashboardStatsDTO;
use App\Repository\BookRepository;
use App\Repository\CategoryRepository;
use App\Repository\UserRepository;

class StatisticsService
{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly UserRepository $userRepository,
    ) {}

    public function getDashboardStats(): DashboardStatsDTO
    {
        $totalBooks = $this->bookRepository->countBooks();
        $reservedBooks = $this->bookRepository->countReservedBooks();
        $unreservedBooks = $this->bookRepository->countUnreservedBooks();
		$totalReservations = $this->bookRepository->countReservations();
		$totalUsers = $this->userRepository->countUsers();
		$totalCategories = $this->categoryRepository->countCategories();
		$reservationsRate = $totalBooks > 0 ? $reservedBooks/$totalBooks * 100 : 0.0;
		$booksByCategory = array_map(
			fn (array $row): array => [
				'category' => (string) $row['category'],
				'total' => (int) $row['total'],
			],
			$this->bookRepository->countBooksByCategory(),
		);
		$topReservedBooks = array_map(
			fn (array $row): array => [
				'id' => (int) $row['id'],
				'title' => (string) $row['title'],
				'total' => (int) $row['total'],
			],
			$this->bookRepository->findTopReservedBooks(),
		);

		return new DashboardStatsDTO(
			$totalBooks,
			$reservedBooks,
			$unreservedBooks,
			$totalReservations,
			$totalUsers,
			$totalCategories,
			$reservationsRate,
			$booksByCategory,
			$topReservedBooks
			);
    }
}