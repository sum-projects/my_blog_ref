<?php declare(strict_types=1);

namespace App\DTO;

final readonly class Tag
{
    public function __construct(
        public string $id,
        public string $name
    ) {
    }
}
