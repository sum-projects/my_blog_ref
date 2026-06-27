<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\UpdatePostRequest;
use App\Entity\Post;
use App\Repository\PostRepository;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;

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
        $posts = $this->postRepository->findAll();

        return $this->json([
            'items' => $posts,
            'total' => $this->postRepository->count(),
        ], context: ['groups' => ['post:list']]);
    }

    #[Route('/{id}', name: 'api_post_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Post',
        content: new Model(type: Post::class, groups: ['post:show'])
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    public function get(int $id): JsonResponse
    {
        $post = $this->postRepository->find($id);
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
    public function create(#[MapRequestPayload] CreatePostRequest $request): JsonResponse
    {
        $post = new Post($request->title, $request->content);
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
    public function update(#[MapRequestPayload] UpdatePostRequest $request, int $id): JsonResponse
    {
        $post = $this->postRepository->find($id);
        $post->change($request->toDTO());
        $this->postRepository->save($post);
        return $this->json($post, Response::HTTP_OK, context: ['groups' => ['post:show']]);
    }

    #[Route('/{id}', name: 'api_post_delete', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Post usunieto'
    )]
    public function delete(int $id): JsonResponse
    {
        $post = $this->postRepository->find($id);
        if ($post === null) {
            return $this->json([
                'error' => 'Post nie istnieje.'
            ]);
        }
        $this->postRepository->remove($post);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
