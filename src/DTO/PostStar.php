<?php declare(strict_types=1);

namespace App\DTO;

final readonly class PostStar
{
    public function __construct(
        public int $total,
        public float $mean,
    ) {
    }
}
