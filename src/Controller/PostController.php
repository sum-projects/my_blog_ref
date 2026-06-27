<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\UpdatePostRequest;
use App\Entity\Post;
use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/posts')]
final class PostController extends AbstractController
{
    public function __construct(
        private readonly PostRepository $postRepository,
    ) {
    }

    #[Route('', name: 'api_post_list' ,methods: ['GET'])]
    public function list(PostRepository $postRepository): JsonResponse
    {
        $posts = $postRepository->findAll();

        return $this->json([
            'items' => $posts,
            'total' => $this->postRepository->count(),
        ]);
    }

    #[Route('/{id}', name: 'api_post_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function get(int $id, PostRepository $postRepository): JsonResponse
    {
        $post = $postRepository->find($id);
        if ($post === null) {
            return $this->json([
                'error' => 'Post nie istnieje.'
            ], Response::HTTP_BAD_REQUEST);
        }

        return $this->json($post);
    }

    #[Route('', name: 'api_post_create', methods: ['POST'])]
    public function create(#[MapRequestPayload] CreatePostRequest $request): JsonResponse
    {
        $post = new Post($request->title, $request->content);
        $this->postRepository->save($post);

        return $this->json($post, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_post_update', methods: ['PUT'])]
    public function update(#[MapRequestPayload] UpdatePostRequest $request, int $id): JsonResponse
    {
        $post = $this->postRepository->find($id);
        $post->change($request->toDTO());
        $this->postRepository->save($post);
        return $this->json($post, Response::HTTP_OK);
    }

    #[Route('/{id}', name: 'api_post_delete', requirements: ['id' => '\d+'], methods: ['DELETE'])]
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
