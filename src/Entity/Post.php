<?php declare(strict_types=1);

namespace App\Entity;

use App\DTO\ChangePost;
use App\Enum\PostStatus;
use App\Enum\RoleUser;
use App\Exception\AuthorizationException;
use App\Repository\PostRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Column;
use LogicException;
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

        #[ORM\Column(type: Types::ENUM, nullable: true)]
        #[ORM\JoinColumn(nullable: true)]
        private ?RoleUser  $archiveBy,

        #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'posts')]
        #[ORM\JoinColumn(nullable: false)]
        private User $author,

        #[ORM\ManyToOne(targetEntity: Blog::class, inversedBy: 'posts')]
        private Blog $blog,

        #[ORM\ManyToOne(targetEntity: Category::class)]
        private Category $category,

        /**
         * @var Collection<int, Tag>
         */
        #[ORM\ManyToMany(targetEntity: Tag::class)]
        private Collection $tags,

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

    public static function new(string $title, string $content, User $author, Blog $blog, Category $category): self
    {
        if (!$blog->isActive()) {
            throw new LogicException('Comment cannot be added to not active blog.');
        }

        return new self(
            Uuid::v4(),
            $title,
            $content,
            PostStatus::Draft,
            null,
            $author,
            $blog,
            $category,
            new ArrayCollection(),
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

    public function archiveBy(): ?RoleUser
    {
        return $this->archiveBy;
    }

    public function author(): User
    {
        return $this->author;
    }

    public function blog(): Blog
    {
        return $this->blog;
    }

    public function category(): Category
    {
        return $this->category;
    }

    /**
     * @return Collection<int, Tag>
     */
    public function tags(): Collection
    {
        return $this->tags;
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

    public function change(ChangePost $changePost, ?Category $category): void
    {
        if (!$this->blog->isActive()) {
            throw new LogicException('Post cannot be updated.');
        }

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

        if (
            $changePost->category !== null &&
            $this->category->id()->equals($changePost->category)
        ) {
            $this->category = $category;
            $edited = true;
        }

        if ($edited) {
            $this->updatedAt = new DateTimeImmutable();
        }
    }

    public  function archive(User $user): void
    {
        if ($this->status->isArchived()) {
            return;
        }

        if ($user->isAdmin()) {
            $this->archiveBy = RoleUser::ROLE_ADMIN;
        } elseif ($user->isModerator()) {
            $this->archiveBy = RoleUser::ROLE_MODERATOR;
        } else {
            $this->archiveBy = RoleUser::ROLE_AUTHOR;
        }

        $this->status = PostStatus::Archived;
        $this->updatedAt = new DateTimeImmutable();
    }

    public  function publish(User $user): void
    {
        if (!$this->status->isArchived()) {
            return;
        }

        $can = match ($this->archiveBy()) {
            RoleUser::ROLE_ADMIN => $user->isAdmin(),
            RoleUser::ROLE_MODERATOR => $user->isModerator() || $user->isAdmin(),
            RoleUser::ROLE_AUTHOR => $user->isAuthor(),
            default => false,
        };

        if (!$can) {
            return;
        }

        $this->status = PostStatus::Published;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function authorize(User $user): void
    {
        if (!$this->status->isDraft()) {
            throw AuthorizationException::mustBeDraft();
        }

        if (!$user->isAdmin() || $user->isModerator()) {
            throw AuthorizationException::mustBeAdminOrModerator($user->id());
        }

        $this->status = PostStatus::Published;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function setComment(Comment $comment): void
    {
        $this->comments->add($comment);
    }

    public function addTag(Tag $tag): void
    {
        if ($this->tags->count() === 10) {
            return;
        }

        if ($this->tags->contains($tag)) {
            return;
        }

        $this->tags->add($tag);
    }
}
