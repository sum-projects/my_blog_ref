<?php declare(strict_types=1);

namespace App\Controller\Response;

final readonly class PostStar
{
    public function __construct(
        public int $total,
        public float $mean,
    ) {
    }
}
