<?php declare(strict_types=1);

namespace App\Exception;

use Exception;
use Symfony\Component\Uid\Uuid;

class AuthorizationException extends Exception
{
    public static function mustBeDraft(): self
    {
        return new self('Post is not draft.');
    }

    public static function mustBeAdminOrModerator(Uuid $id): self
    {
        return new self(sprintf('Post is not admin or moderator id "%s".', $id->toString()));
    }
}
