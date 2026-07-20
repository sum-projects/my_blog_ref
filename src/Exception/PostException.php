<?php declare(strict_types=1);

namespace App\Exception;

use LogicException;
use Symfony\Component\Uid\Uuid;

class PostException extends LogicException
{
    public static function postNotFound(Uuid $postId): self
    {
        return new self(sprintf('Not exist post with id "%s".', $postId->toString()));

    }
}
