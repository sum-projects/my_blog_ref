<?php declare(strict_types=1);

namespace App\App\Panel\Controller;

use App\Controller\Request\PaginationQuery;
use App\Controller\Response\FullPost;
use App\Query\FullPostQuery;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Uid\Uuid;

#[Route('/api/')]
#[OA\Tag('Posts')]
final class GetPostController extends AbstractController
{
    public function __construct(
        private readonly FullPostQuery $fullPostQuery,
    ) {
    }

    #[Route('blogs/{blogId}/posts/{id}', name: 'api_post_show', methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Post',
        content: new Model(type: FullPost::class)
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    public function index(Uuid $id, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $post = $this->fullPostQuery->get($id, $paginationQuery);
        if ($post === null) {
            return $this->json([
                'error' => 'Post nie istnieje.'
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json($post);
    }
}
