<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Request\CreateBlogRequest;
use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Request\UpdateBlogRequest;
use App\Controller\Response\FullBlog;
use App\Controller\Response\SimpleBlog;
use App\Controller\Response\SimplePost;
use App\Entity\Blog;
use App\Entity\User;
use App\Query\FullBlogQuery;
use App\Query\ListBlogsQuery;
use App\Repository\BlogRepository;
use App\Service\BlogService;
use Doctrine\Common\Collections\ArrayCollection;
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
use Symfony\Component\Uid\Uuid;


#[Route('/api/blogs')]
#[OA\Tag('Blogs')]
class BlogController extends AbstractController
{
    public function __construct(
        private ListBlogsQuery $listBlogsQuery,
        private BlogRepository $blogRepository,
        private FullBlogQuery $fullBlogQuery,
        private BlogService $blogService,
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
    public function list(#[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $blogs = $this->listBlogsQuery->get($paginationQuery);
        return $this->json([
            'items' => $blogs,
            'total' => $this->blogRepository->countAll(),
        ]);
    }

    #[Route('/{id}', name: 'api_blog_show', methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Blog',
        content: new Model(type: FullBlog::class)
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Blog nie znaleziony')]
    public function get(Uuid $id, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $blog = $this->fullBlogQuery->get($id, $paginationQuery);

        if ($blog === null) {
            return $this->json([
                'error' => 'Blog nie istnieje.'
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json($blog);
    }

    #[Route('', name: 'api_blog_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreateBlogRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Blog utworzono',
        content: new Model(type: FullBlog::class)
    )]
    #[IsGranted('ROLE_USER')]
    public function create(#[MapRequestPayload] CreateBlogRequest $request, #[CurrentUser] User $user, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $blog = $this->blogService->newBlog($request, $user, $paginationQuery);
        return $this->json($blog, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_blog_update', methods: ['PUT'])]
    #[OA\RequestBody(required: true, content: new Model(type: UpdateBlogRequest::class))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Blog aktualizowano',
        content: new Model(type: FullBlog::class)
    )]
//    #[IsGranted(PostVoter::EDIT, 'post')] NAPRAWIĆ
    public function update(#[MapRequestPayload] UpdateBlogRequest $request, Blog $blog, #[CurrentUser] User $user, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $updateBlog = $this->blogService->updateBlog($request->toDTO(), $blog->id(), $user, $paginationQuery);
        return $this->json($updateBlog, Response::HTTP_OK);
    }

    #[Route('/{id}/switch-active', name: 'api_blog_switch_active', methods: ['PUT'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Zmieniono aktywność bloga',
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    public function switchActive(Blog $blog, #[CurrentUser] User $user): JsonResponse
    {
        $switchActive = $this->blogService->switchActive($blog->id(), $user);
        if ($switchActive === true) {
            return $this->json(null, Response::HTTP_OK);
        }
        return $this->json($switchActive, Response::HTTP_NOT_FOUND);
    }
}
