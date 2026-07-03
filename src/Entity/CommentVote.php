<?php

namespace App\Entity;

use App\Enum\CommentVote as CommentVoteEnum;
use App\Repository\CommentVoteRepository;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: CommentVoteRepository::class)]
class CommentVote
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: UuidType::NAME, unique: true)]
        private Uuid $id,

        #[ORM\Column(type: Types::ENUM)]
        private CommentVoteEnum $vote,

        #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'commentVotes')]
        private User $author,

        #[ORM\ManyToOne(targetEntity: Comment::class, inversedBy: 'votes')]
        private Comment $comment,

        #[ORM\Column]
        private DateTimeImmutable $createdAt,
        #[ORM\Column]
        private DateTimeImmutable $updatedAt,
    ) {
    }

    public static function new(CommentVoteEnum $vote, User $author, Comment $comment): CommentVote
    {
        return new self(
            Uuid::v4(),
            $vote,
            $author,
            $comment,
            new DateTimeImmutable(),
            new DateTimeImmutable(),
        );
    }

    public function id(): Uuid
    {
        return $this->id;
    }

    public function vote(): CommentVoteEnum
    {
        return $this->vote;
    }

    public function author(): User
    {
        return $this->author;
    }

    public function comment(): Comment
    {
        return $this->comment;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function changeLike(): void
    {
        if ($this->vote() === CommentVoteEnum::LIKE) {
            $this->vote = CommentVoteEnum::NONE;
            return;
        }

        $this->updatedAt = new DateTimeImmutable();
        $this->vote = CommentVoteEnum::LIKE;
    }

    public function changeUnlike(): void
    {
        if ($this->vote() === CommentVoteEnum::UNLIKE) {
            $this->vote = CommentVoteEnum::NONE;
            return;
        }

        $this->updatedAt = new DateTimeImmutable();
        $this->vote = CommentVoteEnum::UNLIKE;
    }
}
