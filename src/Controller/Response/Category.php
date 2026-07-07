<?php declare(strict_types=1);

namespace App\Controller\Response;

final readonly class Category
{
    public function __construct(
        public string $id,
        public string $name
    ) {
    }
}
