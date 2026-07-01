<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Request\CreateCommentRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Request\PostStarRequest;
use App\Controller\Response\Comment;
use App\Entity\PostStar;
use App\Entity\User;
use App\Repository\PostStarRepository;
use App\Service\StarService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;
use OpenApi\Attributes as OA;

#[Route('/api')]
#[OA\Tag('Stars')]
final class StarController extends AbstractController
{
    public function __construct(
        private readonly StarService $starService,
    ) {
    }

    #[Route('/posts/{postId}/star', name: 'api_post_star_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: PostStarRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Ocene gwiazdkową utworzono',
        content: new Model(type: PostStar::class)
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    #[IsGranted('ROLE_USER')]
    public function create(#[MapRequestPayload] PostStarRequest $request, Uuid $postId, #[CurrentUser] User $user): JsonResponse
    {
        $result = $this->starService->handle($request, $user, $postId);

        if ($result) {
            return $this->json(null, Response::HTTP_CREATED);
        }

        return $this->json(null, Response::HTTP_NOT_FOUND);
    }
}
