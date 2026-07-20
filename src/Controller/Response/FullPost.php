<?php declare(strict_types=1);

namespace App\Controller\Response;


use App\Entity\User;
use App\Enum\PostStatus;
use DateTimeImmutable;
use Symfony\Component\Validator\Constraints\Collection;

final readonly class FullPost
{
    public function __construct(
        public string $id,
        public string $title,
        public string $content,
        public string $authorEmail,
        public string $blogUrl,
        public string $blogTitle,
        public Category $category,
        /**
         * @var array<Tag>
         */
        public array $tags,
        /**
         * @var array<Comment>
         */
        public array $comments,
        public PostStar $star,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }
}
