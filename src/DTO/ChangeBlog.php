<?php declare(strict_types=1);

namespace App\DTO;


use Symfony\Component\Uid\Uuid;

final readonly class ChangeBlog
{
    public function __construct(
        public ?string $title,
        public ?string $description,
        public ?Uuid $categoryId,
    ) {
    }
}
