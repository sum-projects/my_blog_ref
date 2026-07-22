<?php declare(strict_types=1);

namespace App\Message\CommandHandler;

use App\Controller\Request\PaginationQuery;
use App\Controller\Response\FullPost;
use App\DTO\ChangePost;
use App\Message\Command\UpdatePost;
use App\Message\Event\PostWasUpdated;
use App\Service\PostService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Messenger\MessageBusInterface;

/**
 * Handler polecenia UpdatePost.
 *
 * PostService::updatePost sam rzuca PostException/CategoryException, gdy post
 * lub kategoria nie istnieją — handler nie musi tego duplikować.
 */
#[AsMessageHandler(bus: 'command.bus')]
final readonly class UpdatePostHandler
{
    public function __construct(
        private PostService $postService,
        private MessageBusInterface $eventBus,
    ) {
    }

    public function __invoke(UpdatePost $command): FullPost
    {
        $post = $this->postService->updatePost(
            new ChangePost($command->title, $command->content, $command->categoryId),
            $command->postId,
            new PaginationQuery($command->commentsPage, $command->commentsLimit),
        );

        $this->eventBus->dispatch(new PostWasUpdated(
            $post->id,
            $post->authorEmail,
            $post->title,
        ));

        return $post;
    }
}
