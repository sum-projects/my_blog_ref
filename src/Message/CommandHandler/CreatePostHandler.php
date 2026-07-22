<?php declare(strict_types=1);

namespace App\Message\CommandHandler;

use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\FullPost;
use App\Exception\BlogException;
use App\Message\Command\CreatePost;
use App\Message\Event\PostWasCreated;
use App\Repository\BlogRepository;
use App\Repository\UserRepository;
use App\Service\PostService;
use RuntimeException;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Messenger\MessageBusInterface;

/**
 * Handler polecenia CreatePost.
 *
 * Rola handlera to cienki "adapter": rozwiązuje identyfikatory z polecenia
 * na encje, deleguje właściwą logikę do PostService, a po sukcesie publikuje
 * zdarzenie domenowe na szynie zdarzeń. Zwraca gotowy read-model (FullPost),
 * który kontroler oddaje jako odpowiedź HTTP.
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class CreatePostHandler
{
    public function __construct(
        private PostService $postService,
        private BlogRepository $blogRepository,
        private UserRepository $userRepository,
        private MessageBusInterface $eventBus,
    ) {
    }

    public function __invoke(CreatePost $command): FullPost
    {
        $blog = $this->blogRepository->getOneById($command->blogId);
        if ($blog === null) {
            throw BlogException::blogNotFound($command->blogId);
        }

        $author = $this->userRepository->find($command->authorId);
        if ($author === null) {
            throw new RuntimeException('Author not found: ' . $command->authorId);
        }

        $request = new CreatePostRequest(
            $command->title,
            $command->content,
            $command->categoryId,
            $command->tagIds,
        );

        // Nowy post nie ma jeszcze komentarzy, więc paginacja jest tu bez znaczenia.
        $post = $this->postService->newPost($request, $author, $blog, new PaginationQuery());

        $this->eventBus->dispatch(new PostWasCreated(
            $post->id,
            $post->authorEmail,
            $post->title,
        ));

        return $post;
    }
}
