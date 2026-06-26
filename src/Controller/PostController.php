<?php

namespace App\Controller;

use App\Entity\Post;
use App\Repository\PostRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PostController extends AbstractController
{
    #[Route('/api/post', methods: ['GET'])]
    public function index(PostRepository $postRepository): JsonResponse
    {
        $posts = $postRepository->findAll();

        return $this->json($posts);
    }

    #[Route('/api/post', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) {
            return $this->json([
                'error' => 'Niepoprawny JSON.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $title = $data['title'];
        $content = $data['content'];
        if (!isset($title) || trim($title) === '') {
            return $this->json([
                'error' => 'Pole title jest wymagane.'
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!isset($content) || trim($content) === '') {
            return $this->json([
                'error' => 'Pole content jest wymagane.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $post = new Post();
        $post->setTitle($title);
        $post->setContent($content);
        $post->setCreateAt(new DateTimeImmutable());

        $entityManager->persist($post);
        $entityManager->flush();

        return $this->json($post, Response::HTTP_CREATED);
    }
}
