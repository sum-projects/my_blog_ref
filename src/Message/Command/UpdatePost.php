<?php declare(strict_types=1);

namespace App\Message\Command;

use Symfony\Component\Uid\Uuid;

/**
 * Intencja: zaktualizuj istniejący post.
 *
 * Pola opcjonalne (null) oznaczają "nie zmieniaj tej wartości".
 * commentsPage/commentsLimit dotyczą paginacji komentarzy zwracanych
 * w odpowiedzi (read-model budowany przez handler).
 */
final readonly class UpdatePost
{
    public function __construct(
        public Uuid $postId,
        public ?string $title,
        public ?string $content,
        public ?Uuid $categoryId,
        public int $commentsPage = 1,
        public int $commentsLimit = 20,
    ) {
    }
}
