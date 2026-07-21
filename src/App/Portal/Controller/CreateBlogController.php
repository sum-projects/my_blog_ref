<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Controller\Request\CreateBlogRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\FullBlog;
use App\Entity\User;
use App\Service\BlogService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;


#[Route('/api/blogs')]
#[OA\Tag('Blogs')]
class CreateBlogController extends AbstractController
{
    public function __construct(
        private BlogService $blogService,
    ) {
    }

    #[Route('', name: 'api_blog_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreateBlogRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Blog utworzono',
        content: new Model(type: FullBlog::class)
    )]
    #[IsGranted('ROLE_USER')]
    public function index(#[MapRequestPayload] CreateBlogRequest $request, #[CurrentUser] User $user, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $blog = $this->blogService->newBlog($request, $user, $paginationQuery);
        return $this->json($blog, Response::HTTP_CREATED);
    }
}
