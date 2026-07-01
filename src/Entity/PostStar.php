<?php

namespace App\Entity;

use App\Repository\PostStarRepository;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use LogicException;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: PostStarRepository::class)]
class PostStar
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: UuidType::NAME, unique: true)]
        private Uuid $id,

        #[ORM\Column(type: Types::FLOAT, nullable: false)]
        private float $star,

        #[ORM\ManyToOne(targetEntity: Post::class, inversedBy: 'stars')]
        private Post $post,

        #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'stars')]
        private User $author,

        #[ORM\Column]
        private DateTimeImmutable $createdAt,
        #[ORM\Column]
        private DateTimeImmutable $updatedAt,
    ) {
    }

    public static function new(float $star, Post $post, User $author): self
    {
        if ($post->status()->isArchived()) {
            throw new LogicException('Comment cannot be added to archived posts.');
        }

        return new self(
            Uuid::v4(),
            $star,
            $post,
            $author,
            new DateTimeImmutable(),
            new DateTimeImmutable(),
        );
    }

    public function change(float $star): void
    {
        if ($star === $this->star) {
            return;
        }
        $this->star = $star;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function id(): Uuid
    {
        return $this->id;
    }

    public function star(): float
    {
        return $this->star;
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
}
