<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Controller\Request\PaginationQuery;
use App\Controller\Request\UpdateBlogRequest;
use App\Controller\Response\FullBlog;
use App\Entity\Blog;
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


#[Route('/api/blogs')]
#[OA\Tag('Blogs')]
class UpdateBlogController extends AbstractController
{
    public function __construct(
        private BlogService $blogService,
    ) {
    }

    #[Route('/{id}', name: 'api_blog_update', methods: ['PUT'])]
    #[OA\RequestBody(required: true, content: new Model(type: UpdateBlogRequest::class))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Blog aktualizowano',
        content: new Model(type: FullBlog::class)
    )]
//    #[IsGranted(PostVoter::EDIT, 'post')] NAPRAWIĆ
    public function index(#[MapRequestPayload] UpdateBlogRequest $request, Blog $blog, #[CurrentUser] User $user, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $updateBlog = $this->blogService->updateBlog($request->toDTO(), $blog->id(), $user, $paginationQuery);
        return $this->json($updateBlog, Response::HTTP_OK);
    }
}
