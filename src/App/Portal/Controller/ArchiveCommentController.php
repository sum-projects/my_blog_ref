<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Controller\Request\CreateCommentRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\Comment;
use App\Entity\Comment as CommentEntity;
use App\Entity\User;
use App\Query\ListCommentsQuery;
use App\Repository\CommentRepository;
use App\Security\Voter\CommentVoter;
use App\Service\CommentService;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

#[Route('/api')]
#[OA\Tag('Comments')]
final class ArchiveCommentController extends AbstractController
{
    public function __construct(
        private readonly CommentService $commentService
    ) {
    }

    #[Route('/comments/{id}/archive', name: 'api_post_comment_archive', methods: ['POST'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Komentarz usunięto'
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    #[IsGranted(CommentVoter::ARCHIVE, 'post')]
    public function index(CommentEntity $comment): JsonResponse
    {
        $result = $this->commentService->publishComment($comment->id());
        if ($result) {
            return $this->json(null, Response::HTTP_NO_CONTENT);
        }

        return $this->json(null, Response::HTTP_NOT_FOUND);
    }
}
