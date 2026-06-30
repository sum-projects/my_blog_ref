<?php

namespace App\Security\Voter;

use App\Entity\Comment;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

final class CommentVoter extends Voter
{
    public const ARCHIVE = 'COMMENT_ARCHIVE';
    public const PUBLISH = 'COMMENT_PUBLISH';

    public function __construct(
        private readonly Security $security,
    ) {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [
                self::ARCHIVE,
                self::PUBLISH,
            ], true)
            && $subject instanceof Comment;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        return match ($attribute) {
            self::ARCHIVE => $this->canArchive($subject),
            self::PUBLISH => $this->canPublish($subject),
            default => false,
        };
    }

    private function canArchive(mixed $subject): bool
    {
        return $this->security->isGranted('ROLE_ADMIN');
    }

    private function canPublish(mixed $subject): bool
    {
        return $this->security->isGranted('ROLE_ADMIN');
    }
}
