<?php

namespace App\Entity;

use App\Enum\CommentStatus;
use App\Enum\PostStatus;
use App\Repository\CommentRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use LogicException;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: CommentRepository::class)]
class Comment
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: UuidType::NAME, unique: true)]
        private Uuid $id,

        #[ORM\Column(type: Types::TEXT)]
        private string $content,

        /**
         * @var Collection<int, CommentVote>
         */
        #[ORM\OneToMany(targetEntity: CommentVote::class, mappedBy: 'comment', orphanRemoval: true)]
        private Collection $votes,

        #[ORM\Column]
        private CommentStatus $status,

        #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'posts')]
        #[ORM\JoinColumn(nullable: false)]
        private User $author,

        #[ORM\ManyToOne(targetEntity: Post::class, inversedBy: 'comments')]
        private Post $post,

        #[ORM\Column]
        private DateTimeImmutable $createdAt,
        #[ORM\Column]
        private DateTimeImmutable $updatedAt,
    ) {
    }

    public static function new(string $content, User $author, Post $post): self
    {
        if ($post->status()->isArchived()) {
            throw new LogicException('Comment cannot be added to archived posts.');
        }

        $self = new self(
            Uuid::v4(),
            $content,
            new ArrayCollection(),
            CommentStatus::Published,
            $author,
            $post,
            new DateTimeImmutable(),
            new DateTimeImmutable(),
        );

        $post->setComment($self);

        return $self;
    }

    public function id(): Uuid
    {
        return $this->id;
    }

    public function content(): string
    {
        return $this->content;
    }

    public function votes(): Collection
    {
        return $this->votes;
    }

    public function likes(): int
    {
        return $this->likes;
    }

    public function addLike(): void
    {
        if ($this->post->status()->isArchived()) {
            throw new LogicException('Like cannot be added to archived comment.');
        }

        $this->likes++;
    }

    public function unlikes(): int
    {
        return $this->unlikes;
    }

    public function addUnlike(): void
    {
        if ($this->post->status()->isArchived()) {
            throw new LogicException('Unlike cannot be added to archived comment.');
        }

        $this->unlikes++;
    }

    public function status(): CommentStatus
    {
        return $this->status;
    }

    public function post(): Post
    {
        return $this->post;
    }

    public function author(): User
    {
        return $this->author;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function archive(): void
    {
        if ($this->status->isArchived()) {
            return;
        }

        $this->status = CommentStatus::Archived;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function publish(): void
    {
        if (!$this->status->isArchived()) {
            return;
        }

        $this->status = CommentStatus::Published;
        $this->updatedAt = new DateTimeImmutable();
    }
}
