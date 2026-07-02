<?php declare(strict_types=1);

namespace App\Controller\Response;

class CommentVotes
{
    public function __construct(
        public int $likes,
        public int $unlikes,
    ) {
    }
}
