<?php declare(strict_types=1);

namespace App\Controller\Response;

final readonly class SwitchCategory
{
    public function __construct(
        public bool $success,
        public array $usedInPosts = [],
    ) {
    }
}
