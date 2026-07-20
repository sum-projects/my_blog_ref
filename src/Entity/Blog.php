<?php declare(strict_types=1);

namespace App\Entity;

use App\DTO\ChangeBlog;
use App\Exception\AuthorizationException;
use App\Repository\BlogRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: BlogRepository::class)]
class Blog
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: UuidType::NAME, unique: true)]
        private Uuid $id,

        #[ORM\Column(length: 255)]
        private string $title,

        #[ORM\Column(length: 700)]
        private string $description,

        #[ORM\ManyToOne(targetEntity: User::class)]
        private User $owner,

        /**
         * @var Collection<int, User>
         */
        #[ORM\ManyToMany(targetEntity: User::class)]
        private Collection $authors,

        /**
         * @var Collection<int, Post>
         */
        #[ORM\OneToMany(targetEntity: Post::class, mappedBy: 'blog')]
        private Collection $posts,

        #[ORM\ManyToOne(targetEntity: Category::class)]
        private Category $category,

        /**
         * @var Collection<int, Tag>
         */
        #[ORM\ManyToMany(targetEntity: Tag::class)]
        private Collection $tags,

        #[ORM\Column]
        private bool $isActive,

        #[ORM\Column]
        private DateTimeImmutable $createdAt,
        #[ORM\Column]
        private DateTimeImmutable $updatedAt,
    ) {
    }

    public static function new(string $title, string $description, User $owner, Category $category): self
    {
        return new self(
            Uuid::v4(),
            $title,
            $description,
            $owner,
            new ArrayCollection(),
            new ArrayCollection(),
            $category,
            new ArrayCollection(),
            true,
            new DateTimeImmutable(),
            new DateTimeImmutable()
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

    public function description(): string
    {
        return $this->description;
    }

    public function owner(): User
    {
        return $this->owner;
    }

    public function authors(): Collection
    {
        return $this->authors;
    }

    public function posts(): Collection
    {
        return $this->posts;
    }

    public function category(): Category
    {
        return $this->category;
    }

    public function tags(): Collection
    {
        return $this->tags;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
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

    public function change(User $user, ChangeBlog $changePost, ?Category $category): void
    {
        if (!$user->id()->equals($this->owner->id())) {
            throw AuthorizationException::mustBeOwner($user->id());
        }

        if (!$user->isAdmin()) {
            throw AuthorizationException::mustBeAdmin($user->id());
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
            $changePost->description !== null &&
            $changePost->description !== $this->description
        ) {
            $this->description = $changePost->description;
            $edited = true;
        }

        if (
            $category !== null &&
            $this->category->id()->equals($category->id())
        ) {
            $this->category = $category;
            $edited = true;
        }

        if ($edited) {
            $this->updatedAt = new DateTimeImmutable();
        }
    }

    public function switchActive(User $user): void
    {
        if (!$user->id()->equals($this->owner->id())) {
            throw AuthorizationException::mustBeOwner($user->id());
        }

        if (!$user->isAdmin()) {
            throw AuthorizationException::mustBeAdmin($user->id());
        }

        if ($this->isActive) {
            $this->isActive = false;
        } else {
            $this->isActive = true;
        }

        $this->updatedAt = new DateTimeImmutable();
    }
}
