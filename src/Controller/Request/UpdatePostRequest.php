<?php declare(strict_types=1);

namespace App\Controller\Request;

use App\DTO\ChangePost;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UpdatePostRequest
{
    public function __construct(
        #[Assert\Type('string')]
        public string $title,
        #[Assert\Type('string')]
        public string $content,
    ) {
    }

    public function toDTO(): ChangePost
    {
        $title = trim($this->title);
        $content = trim($this->content);
        return new ChangePost(
            $title !== '' ? $title : null,
            $content !== '' ? $content : null,
        );
    }
}
