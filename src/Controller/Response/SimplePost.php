<?php declare(strict_types=1);

namespace App\Controller\Response;

use DateTimeImmutable;

final readonly class SimplePost
{
    public function __construct(
        public string $id,
        public string $title,
        public string $content,
        public string $authorEmail,
        public Category $category,
        /**
         * @var array<Tag>
         */
        public array $tags,
        public int $commentCount,
        public PostStar $postStar,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }
}
