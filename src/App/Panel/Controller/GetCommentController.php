<?php declare(strict_types=1);

namespace App\App\Panel\Controller;

use App\Controller\Request\PaginationQuery;
use App\Controller\Response\Comment;
use App\Query\ListCommentsQuery;
use App\Repository\CommentRepository;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;
use OpenApi\Attributes as OA;

#[Route('/api')]
#[OA\Tag('Comments')]
final class GetCommentController extends AbstractController
{
    public function __construct(
        private readonly CommentRepository $commentRepository,
        private readonly ListCommentsQuery $listCommentsQuery,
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
    public function index(Uuid $id, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $comments = $this->listCommentsQuery->get($id, $paginationQuery);

        return $this->json([
            'items' => $comments,
            'total' => $this->commentRepository->countForPost($id),
        ]);
    }

}
