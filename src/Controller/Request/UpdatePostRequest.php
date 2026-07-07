<?php declare(strict_types=1);

namespace App\Controller\Request;

use App\DTO\ChangePost;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

final readonly class UpdatePostRequest
{
    public function __construct(
        #[Assert\Type('string')]
        public string $title,
        #[Assert\Type('string')]
        public string $content,
        #[Assert\Type('Uuid')]
        public Uuid $categoryId,
        #[Assert\Type('array')]
        public array $tagsId,
    ) {
    }

    public function toDTO(): ChangePost
    {
        $title = trim($this->title);
        $content = trim($this->content);
        $categoryId = $this->categoryId;
        return new ChangePost(
            $title !== '' ? $title : null,
            $content !== '' ? $content : null,
            $categoryId !== null ? $categoryId : null,
        );
    }
}
