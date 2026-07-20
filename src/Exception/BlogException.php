<?php declare(strict_types=1);

namespace App\Exception;

use LogicException;
use Symfony\Component\Uid\Uuid;


class BlogException extends LogicException
{
    public static function blogNotFound(Uuid $blogId): self
    {
        return new self(sprintf('Not exist blog with id "%s".', $blogId->toString()));

    }
}
