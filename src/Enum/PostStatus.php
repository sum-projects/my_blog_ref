<?php declare(strict_types=1);

namespace App\Enum;

enum PostStatus: int
{
    case Published = 1;
    case Archived = 2;

    case Draft = 3;


    public function isArchived(): bool
    {
        return $this === self::Archived;
    }

    public function isDraft(): bool
    {
        return $this === self::Draft;
    }
}
