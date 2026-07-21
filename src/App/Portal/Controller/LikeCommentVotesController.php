<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Entity\CommentVote;
use App\Entity\User;
use App\Service\CommentVotesService;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

#[Route('/api/comments')]
#[OA\Tag('CommentVotes')]
final class LikeCommentVotesController extends AbstractController
{
    public function __construct(
        private readonly CommentVotesService $commentVotesService,
    ) {
    }

    #[Route('/{commentId}/like', name: 'api_comment_like', methods: ['POST'])]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Zaktualizowano like',
        content: new Model(type: CommentVote::class)
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Komentarz nie znaleziony')]
    #[IsGranted('ROLE_USER')]
    public  function index(Uuid $commentId, #[CurrentUser] User $user): JsonResponse
    {
        $result = $this->commentVotesService->like($commentId, $user);

        if ($result) {
            return $this->json(null, Response::HTTP_CREATED);
        }

        return $this->json(null, Response::HTTP_NOT_FOUND);
    }
}
