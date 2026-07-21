<?php declare(strict_types=1);

namespace App\App\Panel\Controller;

use App\Controller\Request\PaginationQuery;
use App\Controller\Response\SimpleBlog;
use App\Query\ListBlogsQuery;
use App\Repository\BlogRepository;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;

#[Route('/api/blogs')]
#[OA\Tag('Blogs')]
class ListBlogController extends AbstractController
{
    public function __construct(
        private ListBlogsQuery $listBlogsQuery,
        private BlogRepository $blogRepository,
    ) {
    }

    #[Route('', name: 'api_blog_list' ,methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Lista blogów',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'item',
                    type: 'array',
                    items: new OA\Items(ref: new Model(type: SimpleBlog::class)),
                ),
                new OA\Property(property: 'total', type: 'integer'),
            ]
        )
    )]
    public function index(#[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $blogs = $this->listBlogsQuery->get($paginationQuery);
        return $this->json([
            'items' => $blogs,
            'total' => $this->blogRepository->countAll(),
        ]);
    }
}
