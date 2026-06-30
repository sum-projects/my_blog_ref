<?php declare(strict_types=1);

namespace App\Enum;

enum CommentStatus: int
{
    case Published = 1;
    case Archived = 2;


    public function isArchived(): bool
    {
        return $this === self::Archived;
    }
}
