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

final class PostController extends AbstractController
{
    public function __construct(
        private readonly PostRepository $postRepository,
    ) {
    }

    #[Route('/api/post', methods: ['GET'])]
    public function index(PostRepository $postRepository): JsonResponse
    {
        $posts = $postRepository->findAll();

        return $this->json($posts);
    }

    #[Route('/api/post', methods: ['POST'])]
    public function create(#[MapRequestPayload] CreatePostRequest $request): JsonResponse
    {
        $post = new Post($request->title, $request->content);
        $this->postRepository->save($post);

        return $this->json($post, Response::HTTP_CREATED);
    }

    #[Route('/api/post/{id}', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, PostRepository $postRepository): JsonResponse
    {
        $post = $postRepository->find($id);
        if ($post === null) {
            return $this->json([
                'error' => 'Post nie istnieje.'
            ], Response::HTTP_BAD_REQUEST);
        }

        return $this->json($post);
    }
}
