<?php declare(strict_types=1);

namespace App\DTO;

use Symfony\Component\Uid\Uuid;

final readonly class ChangePost
{
    public function __construct(
        public ?string $title,
        public ?string $content,
        public ?Uuid $category,
    ) {
    }
}
