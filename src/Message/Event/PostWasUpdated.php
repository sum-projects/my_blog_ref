<?php declare(strict_types=1);

namespace App\Message\Event;

/**
 * Fakt: post został zaktualizowany.
 *
 * @see PostWasCreated — te same zasady: serializowalne dane, 0..n listenerów, async.
 */
final readonly class PostWasUpdated
{
    public function __construct(
        public string $postId,
        public string $authorEmail,
        public string $title,
    ) {
    }
}
