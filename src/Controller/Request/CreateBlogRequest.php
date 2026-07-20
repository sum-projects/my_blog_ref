<?php declare(strict_types=1);

namespace App\Controller\Request;

use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateBlogRequest
{
    public function __construct(
        #[Assert\Type('string')]
        #[Assert\NotBlank]
        public string $title,
        #[Assert\Type('string')]
        #[Assert\NotBlank]
        public string $description,
        #[Assert\NotBlank]
        public Uuid $categoryId,
        /**
         * @var array<Uuid>
         */
        #[Assert\Type('array')]
        public array $tagsId,
    ) {
    }
}
