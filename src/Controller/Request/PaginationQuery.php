<?php declare(strict_types=1);

namespace App\Controller\Request;

final readonly class PaginationQuery
{
    public function __construct(
        public int $page = 1,
        public int $limit = 20,
    ) {
    }

    public function offset()
    {
        return ($this->page - 1) * $this->limit;
    }
}
