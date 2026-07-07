<?php declare(strict_types=1);

namespace App\Exception;

use LogicException;
use Symfony\Component\Uid\Uuid;

class TagException extends LogicException
{
    public static function tagMustExist(Uuid $tagId): self
    {
        return new self(sprintf('Not exist tag with id "%s".', $tagId->toString()));
    }
}
