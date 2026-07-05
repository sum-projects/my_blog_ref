<?php declare(strict_types=1);

namespace App\Entity;

use App\Enum\PostStatus;
use App\Enum\RoleUser;
use App\Repository\UserRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    public function __construct(
        #[ORM\Id]
        #[Groups(['user:me'])]
        #[ORM\Column(type: UuidType::NAME, unique: true)]
        private Uuid $id,

        #[ORM\Column(length: 180, unique: true)]
        #[Groups(['user:me'])]
        private string $email,

        /**
         * @var list<string> The user roles
         */
        #[ORM\Column(type: Types::JSON)]
        #[Groups(['user:me'])]
        private array $roles = [],

        #[ORM\Column]
        private string $password,

        #[ORM\Column(type: Types::STRING)]
        #[Groups(['user:me', 'post:list', 'post:show'])]
        private string $username,

        /**
         * @var Collection<int, Post>
         */
        #[ORM\OneToMany(targetEntity: Post::class, mappedBy: 'author', orphanRemoval: true)]
        private Collection $posts,

        /**
         * @var Collection<int, Comment>
         */
        #[ORM\OneToMany(targetEntity: Comment::class, mappedBy: 'author', orphanRemoval: true)]
        private Collection $comments,

        /**
         * @var Collection<int, PostStar>
         */
        #[ORM\OneToMany(targetEntity: PostStar::class, mappedBy: 'author', orphanRemoval: true)]
        private Collection $stars,

        /**
         * @var Collection<int, CommentVote>
         */
        #[ORM\OneToMany(targetEntity: CommentVote::class, mappedBy: 'author', orphanRemoval: true)]
        private Collection $commentVotes,

        #[ORM\Column]
        #[Groups(['user:me'])]
        private DateTimeImmutable $createdAt,
        #[ORM\Column]
        #[Groups(['user:me'])]
        private DateTimeImmutable $updatedAt,
    ) {
    }

    public static function newUser(string $email, string $username): self
    {
        return new self(
            Uuid::v4(),
            $email,
            [],
            '',
            $username,
            new ArrayCollection(),
            new ArrayCollection(),
            new ArrayCollection(),
            new ArrayCollection(),
            new DateTimeImmutable(),
            new DateTimeImmutable(),
        );
    }

    public static function newAdmin(string $email, string $username): self
    {
        return new self(
            Uuid::v4(),
            $email,
            ['ROLE_ADMIN'],
            '',
            $username,
            new ArrayCollection(),
            new ArrayCollection(),
            new ArrayCollection(),
            new ArrayCollection(),
            new DateTimeImmutable(),
            new DateTimeImmutable(),
        );
    }

    public static function newAuthor(string $email, string $username): self
    {
        return new self(
            Uuid::v4(),
            $email,
            ['ROLE_AUTHOR'],
            '',
            $username,
            new ArrayCollection(),
            new ArrayCollection(),
            new ArrayCollection(),
            new ArrayCollection(),
            new DateTimeImmutable(),
            new DateTimeImmutable(),
        );
    }

    public static function newModerator(string $email, string $username): self
    {
        return new self(
            Uuid::v4(),
            $email,
            ['ROLE_MODERATOR'],
            '',
            $username,
            new ArrayCollection(),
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

    public function email(): string
    {
        return $this->email;
    }

    public function username(): string
    {
        return $this->username;
    }

    /**
     * @return Collection<int, Post>
     */
    public function posts(): Collection
    {
        return $this->posts;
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

    /**
     * @return Collection<int, CommentVote>
     */
    public function commentVotes(): Collection
    {
        return $this->commentVotes;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function isAdmin(): bool
    {
        return in_array('ROLE_ADMIN', $this->roles);
    }

    public function isModerator(): bool
    {
        return in_array('ROLE_MODERATOR', $this->roles);
    }

    public function isAuthor(): bool
    {
        return in_array('ROLE_AUTHOR', $this->roles);
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }
}
