<?php declare(strict_types=1);

namespace App\Service;

use App\Entity\CommentVote;
use App\Entity\User;
use App\Enum\CommentVote as CommentVoteEnum;
use App\Repository\CommentRepository;
use App\Repository\CommentVoteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\Uuid;

final readonly class CommentVotesService
{
    public function __construct(
        private CommentRepository $commentRepository,
        private CommentVoteRepository $commentVoteRepository,
    )
    {
    }

    public function like(Uuid $commentId, User $user): bool
    {
        $comment = $this->commentRepository->getOneBy($commentId);
        if ($comment === null) return false;

        $vote = $this->commentVoteRepository->getOneBy($user->id(), $commentId);

        if ($vote === null) {
            $vote = CommentVote::new(CommentVoteEnum::LIKE, $user, $comment);
        } else {
            $vote->changeLike();
        }

        $this->commentVoteRepository->save($vote);
        return true;
    }

    public function unlike(Uuid $commentId, User $user): bool
    {
        $comment = $this->commentRepository->getOneBy($commentId);
        if ($comment === null) return false;

        $vote = $this->commentVoteRepository->getOneBy($user->id(), $commentId);

        if ($vote === null) {
            $vote = CommentVote::new(CommentVoteEnum::LIKE, $user, $comment);
        } else {
            $vote->changeUnlike();
        }

        $this->commentVoteRepository->save($vote);
        return true;
    }
}
