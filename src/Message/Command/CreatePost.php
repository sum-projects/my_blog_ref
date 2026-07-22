<?php declare(strict_types=1);

namespace App\Message\Command;

use Symfony\Component\Uid\Uuid;

/**
 * Intencja: utwórz nowy post na blogu.
 *
 * Command to polecenie zmiany stanu. Ma dokładnie jeden handler i jest
 * obsługiwany synchronicznie (patrz command.bus w config/packages/messenger.yaml).
 * Niesie tylko proste, serializowalne dane (identyfikatory + wartości),
 * dzięki czemu w razie potrzeby można go też przetwarzać asynchronicznie.
 */
final readonly class CreatePost
{
    /**
     * @param string[] $tagIds
     */
    public function __construct(
        public Uuid $blogId,
        public Uuid $authorId,
        public string $title,
        public string $content,
        public Uuid $categoryId,
        public array $tagIds,
    ) {
    }
}
