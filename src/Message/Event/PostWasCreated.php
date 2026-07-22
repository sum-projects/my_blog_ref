<?php declare(strict_types=1);

namespace App\Message\Event;

/**
 * Fakt: post został utworzony.
 *
 * Event opisuje coś, co już się wydarzyło. Może mieć 0..n listenerów
 * i jest przetwarzany asynchronicznie przez workera (routing -> async).
 * Dlatego niesie wyłącznie proste, serializowalne dane — nie encje.
 */
final readonly class PostWasCreated
{
    public function __construct(
        public string $postId,
        public string $authorEmail,
        public string $title,
    ) {
    }
}
