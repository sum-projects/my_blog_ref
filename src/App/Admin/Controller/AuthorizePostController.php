<?php declare(strict_types=1);

namespace App\App\Admin\Controller;

use App\Entity\Post;
use App\Entity\User;
use App\Service\PostService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/')]
#[OA\Tag('Posts')]
final class AuthorizePostController extends AbstractController
{
    public function __construct(
        private readonly PostService $postService,
    ) {
    }

    #[Route('{id}/authorize', name: 'api_post_authorize', methods: ['PUT'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Post zautoryzowany',
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    #[IsGranted('ROLE_MODERATOR')]
    public function index(Post $post, #[CurrentUser] User $user): JsonResponse
    {
        if ($this->postService->authorizePost($post->id(), $user)) {
            return $this->json(null, Response::HTTP_NO_CONTENT);
        }
        return $this->json(null, Response::HTTP_NOT_FOUND);
    }
}
