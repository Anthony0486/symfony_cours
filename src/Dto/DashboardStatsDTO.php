<?php

namespace App\DTO;
final readonly class DashboardStatsDTO
{
    public function __construct(
        public int $totalBooks,
        public int $reservedBooks,
        public int $unreservedBooks,
        public int $totalReservations,
        public int $totalUsers,
        public int $totalCategories,
        public float $reservationRate,
        /**
         * list<array{category: string, total: int}>
         */
        public array $booksByCategory,
        /**
         * list<array{title: string, total: int}>
         */
        public array $topReservedBooks,
    ) {
    }
}