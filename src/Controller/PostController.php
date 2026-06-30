<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\UpdatePostRequest;
use App\Controller\Response\FullPost;
use App\Controller\Response\SimplePost;
use App\Entity\Post;
use App\Entity\User;
use App\Enum\PostStatus;
use App\Query\FullPostQuery;
use App\Query\ListPostsQuery;
use App\Repository\PostRepository;
use App\Repository\UserRepository;
use App\Service\PostService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Uid\Uuid;

#[Route('/api/posts')]
#[OA\Tag('Posts')]
final class PostController extends AbstractController
{
    public function __construct(
        private readonly PostRepository $postRepository,
        private readonly FullPostQuery $fullPostQuery,
        private readonly ListPostsQuery $listPostsQuery,
        private readonly PostService $postService,
    ) {
    }

    #[Route('', name: 'api_post_list' ,methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Lista postów',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'item',
                    type: 'array',
                    items: new OA\Items(ref: new Model(type: SimplePost::class)),
                ),
                new OA\Property(property: 'total', type: 'integer'),
            ]
        )
    )]
    public function list(): JsonResponse
    {
        $posts = $this->listPostsQuery->get();

        return $this->json([
            'items' => $posts,
            'total' => $this->postRepository->countAll(),
        ]);
    }

    #[Route('/{id}', name: 'api_post_show', methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Post',
        content: new Model(type: FullPost::class)
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    public function get(Uuid $id): JsonResponse
    {
        $post = $this->fullPostQuery->get($id);
        if ($post === null) {
            return $this->json([
                'error' => 'Post nie istnieje.'
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json($post);
    }

    #[Route('', name: 'api_post_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreatePostRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Post utworzono',
        content: new Model(type: FullPost::class)
    )]
    public function create(#[MapRequestPayload] CreatePostRequest $request, #[CurrentUser] User $user): JsonResponse
    {
        $post = $this->postService->newPost($request, $user);
        return $this->json($post, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_post_update', methods: ['PUT'])]
    #[OA\RequestBody(required: true, content: new Model(type: UpdatePostRequest::class))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Post aktualizowano',
        content: new Model(type: FullPost::class)
    )]
    public function update(#[MapRequestPayload] UpdatePostRequest $request, Uuid $id): JsonResponse
    {
        $updatePost = $this->postService->updatePost($request, $id);
        return $this->json($updatePost, Response::HTTP_OK);
    }

    #[Route('/{id}/archive', name: 'api_post_archaive', methods: ['PUT'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Post usunięto'
    )]
    public function archive(Uuid $id): JsonResponse
    {
        $this->postService->archivePost($id);
        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/{id}/publish', name: 'api_post_publish', methods: ['PUT'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Post opublikowany',
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    public function publish(Uuid $id): JsonResponse
    {
        $this->postService->publishPost($id);
        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
