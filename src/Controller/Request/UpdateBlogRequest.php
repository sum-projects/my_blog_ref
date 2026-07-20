<?php declare(strict_types=1);

namespace App\Controller\Request;

use App\DTO\ChangeBlog;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;


final readonly class UpdateBlogRequest
{
    public function __construct(
        #[Assert\Type('string')]
        public ?string $title,
        #[Assert\Type('string')]
        public ?string $description,
        #[Assert\Type('Uuid')]
        public ?Uuid $categoryId,
    ) {
    }

    public function toDTO(): ChangeBlog
    {
        $title = trim($this->title);
        $description = trim($this->description);
        return new ChangeBlog(
            $title !== '' ? $title : null,
            $description !== '' ? $description : null,
            $this->categoryId !== '' ? $this->categoryId : null,
        );
    }
}
