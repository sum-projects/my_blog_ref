<?php declare(strict_types=1);

namespace App\Controller\Response;

use DateTimeImmutable;

final readonly class Comment
{
    public function __construct(
        public string $id,
        public string $content,
        public int $likes,
        public int $unlikes,
        public string $authorEmail,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }
}
