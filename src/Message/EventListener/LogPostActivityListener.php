<?php declare(strict_types=1);

namespace App\Message\EventListener;

use App\Message\Event\PostWasCreated;
use App\Message\Event\PostWasUpdated;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Przykładowy listener zdarzeń — prosty audyt aktywności na postach.
 *
 * W Messengerze "listener" zdarzenia to zwykły handler podpięty pod szynę
 * zdarzeń (event.bus). Jedna klasa może obsługiwać wiele zdarzeń (atrybut
 * na metodzie), a jedno zdarzenie może mieć wielu takich listenerów —
 * np. obok logowania: powiadomienia e-mail, przeliczanie statystyk, indeksacja.
 *
 * $auditLogger jest wstrzykiwany z dedykowanego kanału monologa "audit"
 * (konwencja MonologBundle: nazwa argumentu = <kanał>Logger).
 */
final readonly class LogPostActivityListener
{
    public function __construct(
        private LoggerInterface $auditLogger,
    ) {
    }

    #[AsMessageHandler(bus: 'event.bus')]
    public function onPostWasCreated(PostWasCreated $event): void
    {
        $this->auditLogger->info('Post created', [
            'postId' => $event->postId,
            'author' => $event->authorEmail,
            'title' => $event->title,
        ]);
    }

    #[AsMessageHandler(bus: 'event.bus')]
    public function onPostWasUpdated(PostWasUpdated $event): void
    {
        $this->auditLogger->info('Post updated', [
            'postId' => $event->postId,
            'author' => $event->authorEmail,
            'title' => $event->title,
        ]);
    }
}
