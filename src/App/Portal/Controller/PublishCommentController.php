<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Entity\Comment as CommentEntity;
use App\Security\Voter\CommentVoter;
use App\Service\CommentService;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api')]
#[OA\Tag('Comments')]
final class PublishCommentController extends AbstractController
{
    public function __construct(
        private readonly CommentService $commentService
    ) {
    }

    #[Route('/comments/{id}/publish', name: 'api_post_comment_publish', methods: ['POST'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Komentarz opublikowany',
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    #[IsGranted(CommentVoter::PUBLISH, 'post')]
    public function index(CommentEntity $comment): JsonResponse
    {
        $result = $this->commentService->publishComment($comment->id());
        if ($result) {
            return $this->json(null, Response::HTTP_NO_CONTENT);
        }

        return $this->json(null, Response::HTTP_NOT_FOUND);
    }
}
