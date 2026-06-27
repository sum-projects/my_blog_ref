<?php

namespace App\Entity;

use App\DTO\ChangePost;
use App\Repository\PostRepository;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: PostRepository::class)]
class Post
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['post:list'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['post:list', 'post:show'])]
    private DateTimeImmutable $createdAt;
    #[ORM\Column]
    #[Groups(['post:list', 'post:show'])]
    private ?DateTimeImmutable $updatedAt;


    public function __construct(
        #[ORM\Column(length: 255)]
        #[Groups(['post:list', 'post:show'])]
        private string $title,
        #[ORM\Column(type: Types::TEXT)]
        #[Groups(['post:list', 'post:show'])]
        private string $content,
    ) {
        $this->createdAt = new DateTimeImmutable();
        $this->updatedAt = new DateTimeImmutable();
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function title(): ?string
    {
        return $this->title;
    }

    public function content(): ?string
    {
        return $this->content;
    }

    public function createdAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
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
}
