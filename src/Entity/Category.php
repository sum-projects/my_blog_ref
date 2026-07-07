<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    public function __construct(
        #[ORM\Id]
        #[ORM\Column(type: UuidType::NAME, unique: true)]
        private Uuid $id,

        #[ORM\Column(length: 255)]
        private string $name,

        #[ORM\Column]
        private bool $isActive,

        #[ORM\Column]
        private DateTimeImmutable $createdAt,
    ) {
    }

    public static function new(string $name): self
    {
        return new self(
            Uuid::v4(),
            $name,
            true,
            new DateTimeImmutable(),
        );
    }

    public function id(): Uuid
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function activeSwitch(): void
    {
        $this->isActive ? $this->isActive = false : $this->isActive = true;
    }
}
