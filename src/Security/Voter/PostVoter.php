<?php

namespace App\Security\Voter;

use App\Entity\Post;
use App\Entity\User;
use App\Service\PostService;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

final class PostVoter extends Voter
{
    public const EDIT = 'POST_EDIT';
    public const ARCHIVE = 'POST_ARCHIVE';
    public const PUBLISH = 'POST_PUBLISH';

    public function __construct(
        private readonly Security $security,
    ) {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [
            self::EDIT,
            self::ARCHIVE,
            self::PUBLISH,
        ], true)
            && $subject instanceof Post;
    }

    /**
     * @param Post $subject
     */
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }

        return match ($attribute) {
            self::EDIT => $this->canEdit($subject, $user),
            self::ARCHIVE => $this->canArchive($subject, $user),
            self::PUBLISH => $this->canPublish($subject, $user),
            default => false,
        };
    }
    private function canEdit(Post $post, User $user): bool
    {
        if ($this->security->isGranted('ROLE_ADMIN')) {
            return true;
        }

        return $post->author()->id()->equals($user->id());
    }

    private function canArchive(Post $post, User $user): bool
    {
        if ($this->security->isGranted('ROLE_ADMIN')) {
            return true;
        }

        return $post->author()->id()->equals($user->id());
    }

    private function canPublish(Post $post, User $user): bool
    {
        if ($this->security->isGranted('ROLE_ADMIN')) {
            return true;
        }

        return $post->author()->id()->equals($user->id());
    }
}
