<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\UpdatePostRequest;
use App\Entity\Post;
use App\Entity\User;
use App\Enum\PostStatus;
use App\Repository\PostRepository;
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
                    items: new OA\Items(ref: new Model(type: Post::class, groups: ['post:list'])),
                ),
                new OA\Property(property: 'total', type: 'integer'),
            ]
        )
    )]
    public function list(): JsonResponse
    {
        $posts = $this->postRepository->getList();

        return $this->json([
            'items' => $posts,
            'total' => $this->postRepository->countAll(),
        ], context: ['groups' => ['post:list']]);
    }

    #[Route('/{id}', name: 'api_post_show', methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Post',
        content: new Model(type: Post::class, groups: ['post:show'])
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    public function get(Uuid $id): JsonResponse
    {
        $post = $this->postRepository->getOneById($id);
        if ($post === null) {
            return $this->json([
                'error' => 'Post nie istnieje.'
            ], Response::HTTP_NOT_FOUND, context: ['groups' => ['post:show']]);
        }

        return $this->json($post);
    }

    #[Route('', name: 'api_post_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreatePostRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Post utworzono',
        content: new Model(type: Post::class, groups: ['post:show'])
    )]
    public function create(#[MapRequestPayload] CreatePostRequest $request, #[CurrentUser] User $user): JsonResponse
    {
        $post = Post::new($request->title, $request->content, $user);
        $this->postRepository->save($post);

        return $this->json($post, Response::HTTP_CREATED, context: ['groups' => ['post:show']]);
    }

    #[Route('/{id}', name: 'api_post_update', methods: ['PUT'])]
    #[OA\RequestBody(required: true, content: new Model(type: UpdatePostRequest::class))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Post aktualizowano',
        content: new Model(type: Post::class, groups: ['post:show'])
    )]
    public function update(#[MapRequestPayload] UpdatePostRequest $request, Uuid $id): JsonResponse
    {
        $post = $this->postRepository->getOneById($id);
        $post->change($request->toDTO());
        $this->postRepository->save($post);
        return $this->json($post, Response::HTTP_OK, context: ['groups' => ['post:show']]);
    }

    #[Route('/{id}/archive', name: 'api_post_archaive', methods: ['PUT'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Post usunięto'
    )]
    public function archive(Uuid $id): JsonResponse
    {
        $post = $this->postRepository->getOneById($id);
        if ($post === null) {
            return $this->json(null, Response::HTTP_NOT_FOUND);
        }

        $post->archive();
        $this->postRepository->save($post);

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
        $post = $this->postRepository->getOneById($id, PostStatus::Archived);
        if ($post === null) {
            return $this->json(null, Response::HTTP_NOT_FOUND);
        }

        $post->publish();
        $this->postRepository->save($post);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
