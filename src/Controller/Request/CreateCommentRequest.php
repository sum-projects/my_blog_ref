<?php declare(strict_types=1);

namespace App\Controller\Request;

use Symfony\Component\Validator\Constraints as Assert;

class CreateCommentRequest
{
    public function __construct(
        #[Assert\Type('string')]
        #[Assert\NotBlank]
        public string $content,
    ) {
    }
}
