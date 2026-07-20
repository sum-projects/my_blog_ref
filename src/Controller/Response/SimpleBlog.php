<?php declare(strict_types=1);

namespace App\Controller\Response;

use DateTimeImmutable;

final readonly class SimpleBlog
{
    public function __construct(
        public string $id,
        public string $title,
        public string $description,
        public string $ownerEmail,
        public int $postCount,
        public float $meanPostStar,
        public int $commentCount,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }
}
// Liczba postów
// Średnia opinia postów
// Liczba komentarzy
