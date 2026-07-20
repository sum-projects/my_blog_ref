<?php declare(strict_types=1);

namespace App\Controller\Response;

use DateTimeImmutable;

final readonly class FullBlog
{
    public function __construct(
        public string $id,
        public string $title,
        public string $description,
        public string $ownerEmail,
        /**
         * @var array<SimplePost>
         */
        public array $posts,
        public Category $category,
        /**
         * @var array<Tag>
         */
        public array $tags,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }
}
