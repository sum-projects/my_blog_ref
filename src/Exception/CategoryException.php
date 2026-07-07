<?php declare(strict_types=1);

namespace App\Exception;

use LogicException;
use Symfony\Component\Uid\Uuid;

class CategoryException extends LogicException
{
    public static function categoryMustExist(Uuid $categoryId): self
    {
        return new self(sprintf('Not exist category with id "%s".', $categoryId->toString()));
    }
}
