<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Controller\Request\CreatePostRequest;
use App\Controller\Response\FullPost;
use App\Entity\User;
use App\Message\Command\CreatePost;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

#[Route('/api/')]
#[OA\Tag('Posts')]
final class CreatePostController extends AbstractController
{
    use HandleTrait;

    public function __construct(MessageBusInterface $commandBus)
    {
        $this->messageBus = $commandBus;
    }

    #[Route('blogs/{blogId}/posts', name: 'api_post_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreatePostRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Post utworzono',
        content: new Model(type: FullPost::class)
    )]
    #[IsGranted('ROLE_AUTHOR')]
    public function index(Uuid $blogId, #[MapRequestPayload] CreatePostRequest $request, #[CurrentUser] User $user): JsonResponse
    {
        /** @var FullPost $post */
        $post = $this->handle(new CreatePost(
            $blogId,
            $user->id(),
            $request->title,
            $request->content,
            $request->categoryId,
            $request->tagsId,
        ));

        return $this->json($post, Response::HTTP_CREATED);
    }
}
