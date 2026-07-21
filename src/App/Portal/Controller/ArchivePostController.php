<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Entity\Post;
use App\Entity\User;
use App\Security\Voter\PostVoter;
use App\Service\PostService;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/')]
#[OA\Tag('Posts')]
final class ArchivePostController extends AbstractController
{
    public function __construct(
        private readonly PostService $postService,
    ) {
    }

    #[Route('{id}/archive', name: 'api_post_archaive', methods: ['PUT'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Post usunięto'
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    #[IsGranted(PostVoter::ARCHIVE, 'post')]
    public function index(Post $post, #[CurrentUser] User $user): JsonResponse
    {
        if ($this->postService->archivePost($post->id(), $user)) {
            return $this->json(null, Response::HTTP_NO_CONTENT);
        }
        return $this->json(null, Response::HTTP_NOT_FOUND);
    }
}
