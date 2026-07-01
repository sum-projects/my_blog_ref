<?php declare(strict_types=1);

namespace App\Entity;

use App\DTO\ChangePost;
use App\Enum\PostStatus;
use App\Repository\PostRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Column;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Uid\Uuid;
use Doctrine\Common\Collections\Collection;


#[ORM\Entity(repositoryClass: PostRepository::class)]
class Post
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: UuidType::NAME, unique: true)]
        private Uuid $id,

        #[ORM\Column(length: 255)]
        private string $title,

        #[ORM\Column(type: Types::TEXT)]
        private string $content,

        #[ORM\Column(type: Types::ENUM)]
        private PostStatus $status,

        #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'posts')]
        #[ORM\JoinColumn(nullable: false)]
        private User $author,

        /**
         * @var Collection<int, Comment>
         */
        #[ORM\OneToMany(targetEntity: Comment::class, mappedBy: 'post', orphanRemoval: true)]
        private Collection $comments,

        /**
         * @var Collection<int, PostStar>
         */
        #[ORM\OneToMany(targetEntity: PostStar::class, mappedBy: 'post', orphanRemoval: true)]
        private Collection $stars,

        #[ORM\Column]
        private DateTimeImmutable $createdAt,

        #[ORM\Column]
        private DateTimeImmutable $updatedAt,
    ) {
    }

    public static function new(string $title, string $content, User $author): self
    {
        return new self(
            Uuid::v4(),
            $title,
            $content,
            PostStatus::Published,
            $author,
            new ArrayCollection(),
            new ArrayCollection(),
            new DateTimeImmutable(),
            new DateTimeImmutable(),
        );
    }

    public function id(): Uuid
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function content(): string
    {
        return $this->content;
    }

    public function status(): PostStatus
    {
        return $this->status;
    }

    public function author(): User
    {
        return $this->author;
    }

    /**
     * @return Collection<int, Comment>
     */
    public function comments(): Collection
    {
        return $this->comments;
    }

    /**
     * @return Collection<int, PostStar>
     */
    public function stars(): Collection
    {
        return $this->stars;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function change(ChangePost $changePost): void
    {
        $edited = false;

        if (
            $changePost->title !== null &&
            $changePost->title !== $this->title
        ) {
            $this->title = $changePost->title;
            $edited = true;
        }

        if (
            $changePost->content !== null &&
            $changePost->content !== $this->content
        ) {
            $this->content = $changePost->content;
            $edited = true;
        }

        if ($edited) {
            $this->updatedAt = new DateTimeImmutable();
        }
    }

    public  function archive(): void
    {
        if ($this->status->isArchived()) {
            return;
        }

        $this->status = PostStatus::Archived;
        $this->updatedAt = new DateTimeImmutable();
    }

    public  function publish(): void
    {
        if (!$this->status->isArchived()) {
            return;
        }

        $this->status = PostStatus::Published;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function setComment(Comment $comment): void
    {
        $this->comments->add($comment);
    }
}
