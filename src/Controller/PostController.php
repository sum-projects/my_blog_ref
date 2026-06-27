<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Request\CreatePostRequest;
use App\Entity\Post;
use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class PostController extends AbstractController
{
    public function __construct(
        private readonly PostRepository $postRepository,
    ) {
    }

    #[Route('/posts', methods: ['GET'])]
    public function bulk(PostRepository $postRepository): JsonResponse
    {
        $posts = $postRepository->findAll();

        return $this->json($posts);
    }

    #[Route('/post/{id}', requirements: ['id' => '\d+'], methods: ['GET'])]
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

    #[Route('/post', methods: ['POST'])]
    public function create(#[MapRequestPayload] CreatePostRequest $request): JsonResponse
    {
        $post = new Post($request->title, $request->content);
        $this->postRepository->save($post);

        return $this->json($post, Response::HTTP_CREATED);
    }

    #[Route('/post/{id}', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    public function delete(int $id, PostRepository $postRepository): JsonResponse
    {
        $post = $postRepository->find($id);
        if ($post === null) {
            return $this->json([
                'error' => 'Post nie istnieje.'
            ]);
        }
        $this->postRepository->remove($post);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
