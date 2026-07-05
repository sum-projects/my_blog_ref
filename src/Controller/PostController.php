<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\PaginationQuery;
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
use App\Security\Voter\PostVoter;
use App\Service\PostService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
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
    public function list(#[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $posts = $this->listPostsQuery->get($paginationQuery);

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
    public function get(Uuid $id, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $post = $this->fullPostQuery->get($id, $paginationQuery);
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
    #[IsGranted('ROLE_AUTHOR')]
    public function create(#[MapRequestPayload] CreatePostRequest $request, #[CurrentUser] User $user, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $post = $this->postService->newPost($request, $user, $paginationQuery);
        return $this->json($post, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_post_update', methods: ['PUT'])]
    #[OA\RequestBody(required: true, content: new Model(type: UpdatePostRequest::class))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Post aktualizowano',
        content: new Model(type: FullPost::class)
    )]
    #[IsGranted(PostVoter::EDIT, 'post')]
    public function update(#[MapRequestPayload] UpdatePostRequest $request, Post $post, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $updatePost = $this->postService->updatePost($request, $post->id(), $paginationQuery);
        return $this->json($updatePost, Response::HTTP_OK);
    }

    #[Route('/{id}/archive', name: 'api_post_archaive', methods: ['PUT'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Post usunięto'
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    #[IsGranted(PostVoter::ARCHIVE, 'post')]
    public function archive(Post $post, #[CurrentUser] User $user): JsonResponse
    {
        if ($this->postService->archivePost($post->id(), $user)) {
            return $this->json(null, Response::HTTP_NO_CONTENT);
        }
        return $this->json(null, Response::HTTP_NOT_FOUND);
    }

    #[Route('/{id}/publish', name: 'api_post_publish', methods: ['PUT'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Post opublikowany',
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    #[IsGranted(PostVoter::PUBLISH, 'post')]
    public function publish(Post $post, #[CurrentUser] User $user): JsonResponse
    {
        if ($this->postService->publishPost($post->id(), $user)) {
            return $this->json(null, Response::HTTP_NO_CONTENT);
        }
        return $this->json(null, Response::HTTP_NOT_FOUND);
    }

    #[Route('/{id}/authorize', name: 'api_post_authorize', methods: ['PUT'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Post zautoryzowany',
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    #[IsGranted('ROLE_MODERATOR')]
    public function authorize(Post $post, #[CurrentUser] User $user): JsonResponse
    {
        if ($this->postService->authorizePost($post->id(), $user)) {
            return $this->json(null, Response::HTTP_NO_CONTENT);
        }
        return $this->json(null, Response::HTTP_NOT_FOUND);
    }
}
