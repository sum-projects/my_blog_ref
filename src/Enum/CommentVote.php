<?php declare(strict_types=1);

namespace App\Enum;

enum CommentVote: int
{
    case LIKE = 1;

    case UNLIKE = 2;

    case NONE = 3;
}
