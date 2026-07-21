<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Controller\Request\CreateCommentRequest;
use App\Controller\Response\Comment;
use App\Entity\User;
use App\Service\CommentService;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

#[Route('/api')]
#[OA\Tag('Comments')]
final class CreateCommentController extends AbstractController
{
    public function __construct(
        private readonly CommentService $commentService
    ) {
    }


    #[Route('/posts/{id}/comments', name: 'api_post_comment_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreateCommentRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Komentarz utworzono',
        content: new Model(type: Comment::class)
    )]
    #[IsGranted('ROLE_USER')]
    public function index(#[MapRequestPayload] CreateCommentRequest $request, #[CurrentUser] User $user, Uuid $id): JsonResponse
    {
        $comment = $this->commentService->newComment($request, $user, $id);
        return $this->json($comment, Response::HTTP_CREATED);
    }
}
