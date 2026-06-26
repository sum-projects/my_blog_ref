<?php declare(strict_types=1);

namespace App\Controller\Request;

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
    ) {
    }
}
