<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Request\CreateCommentRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\Comment;
use App\Entity\Comment as CommentEntity;
use App\Entity\Post;
use App\Entity\User;
use App\Query\ListCommentsQuery;
use App\Query\ListPostsQuery;
use App\Repository\CommentRepository;
use App\Security\Voter\CommentVoter;
use App\Security\Voter\PostVoter;
use App\Service\CommentService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;
use OpenApi\Attributes as OA;

#[Route('/api')]
#[OA\Tag('Comments')]
final class CommentController extends AbstractController
{
    public function __construct(
        private readonly CommentRepository $commentRepository,
        private readonly ListCommentsQuery $listCommentsQuery,
        private readonly CommentService $commentService
    ) {
    }

    #[Route('/posts/{id}/comments', name: 'api_post_comment_show', methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Lista komentarzy',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'item',
                    type: 'array',
                    items: new OA\Items(ref: new Model(type: Comment::class)),
                ),
                new OA\Property(property: 'total', type: 'integer'),
            ]
        )
    )]
    public function list(Uuid $id, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $comments = $this->listCommentsQuery->get($id, $paginationQuery);

        return $this->json([
            'items' => $comments,
            'total' => $this->commentRepository->countForPost($id),
        ]);
    }

    #[Route('/posts/{id}/comments', name: 'api_post_comment_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreateCommentRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Komentarz utworzono',
        content: new Model(type: Comment::class)
    )]
    #[IsGranted('ROLE_USER')]
    public function create(#[MapRequestPayload] CreateCommentRequest $request, #[CurrentUser] User $user, Uuid $id): JsonResponse
    {
        $comment = $this->commentService->newComment($request, $user, $id);
        return $this->json($comment, Response::HTTP_CREATED);

    }

    #[Route('/comments/{id}/like', name: 'api_post_comment_like', methods: ['POST'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Dodano like',
        content: new Model(type: Comment::class)
    )]
    #[IsGranted('ROLE_USER')]
    public function like(Uuid $id): JsonResponse
    {
        $comment = $this->commentService->likeComment($id);
        return $this->json($comment, Response::HTTP_OK);
    }

    #[Route('/comments/{id}/unlike', name: 'api_post_comment_unlike', methods: ['POST'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Dodano unlike',
        content: new Model(type: Comment::class)
    )]
    #[IsGranted('ROLE_USER')]
    public function unlike(Uuid $id): JsonResponse
    {
        $comment = $this->commentService->unlikeComment($id);
        return $this->json($comment, Response::HTTP_OK);
    }

    #[Route('/comments/{id}/archive', name: 'api_post_comment_archive', methods: ['POST'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Komentarz usunięto'
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    #[IsGranted(CommentVoter::ARCHIVE, 'post')]
    public function archive(CommentEntity $comment): JsonResponse
    {
        $result = $this->commentService->publishComment($comment->id());
        if ($result) {
            return $this->json(null, Response::HTTP_NO_CONTENT);
        }

        return $this->json(null, Response::HTTP_NOT_FOUND);
    }

    #[Route('/comments/{id}/publish', name: 'api_post_comment_publish', methods: ['POST'])]
    #[OA\Response(
        response: Response::HTTP_NO_CONTENT,
        description: 'Komentarz opublikowany',
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    #[IsGranted(CommentVoter::PUBLISH, 'post')]
    public function publish(CommentEntity $comment): JsonResponse
    {
        $result = $this->commentService->publishComment($comment->id());
        if ($result) {
            return $this->json(null, Response::HTTP_NO_CONTENT);
        }

        return $this->json(null, Response::HTTP_NOT_FOUND);
    }
}
