<?php declare(strict_types=1);

namespace App\Controller\Request;

use App\Entity\Category;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreatePostRequest
{
    public function __construct(
        #[Assert\Type('string')]
        #[Assert\NotBlank]
        public string $title,
        #[Assert\Type('string')]
        #[Assert\NotBlank]
        public string $content,
        #[Assert\NotBlank]
        public Uuid $categoryId,
        #[Assert\Type('array')]
        public array $tagsId,
    ) {
    }
}
