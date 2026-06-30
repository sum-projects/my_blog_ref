<?php declare(strict_types=1);

namespace App\Controller\Response;

use DateTimeImmutable;

final readonly class User
{
    public function __construct(
        public string $id,
        public string $email,
        public array $roles,
        public string $username,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }
}
