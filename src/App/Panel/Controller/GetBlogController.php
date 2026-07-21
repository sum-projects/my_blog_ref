<?php declare(strict_types=1);

namespace App\App\Panel\Controller;

use App\Controller\Request\PaginationQuery;
use App\Controller\Response\FullBlog;
use App\Query\FullBlogQuery;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Uid\Uuid;


#[Route('/api/blogs')]
#[OA\Tag('Blogs')]
class GetBlogController extends AbstractController
{
    public function __construct(
        private FullBlogQuery $fullBlogQuery,
    ) {
    }

    #[Route('/{id}', name: 'api_blog_show', methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Blog',
        content: new Model(type: FullBlog::class)
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Blog nie znaleziony')]
    public function index(Uuid $id, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $blog = $this->fullBlogQuery->get($id, $paginationQuery);

        if ($blog === null) {
            return $this->json([
                'error' => 'Blog nie istnieje.'
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json($blog);
    }
}
