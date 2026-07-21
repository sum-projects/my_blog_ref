<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\FullPost;
use App\Entity\User;
use App\Repository\BlogRepository;
use App\Service\PostService;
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

#[Route('/api/')]
#[OA\Tag('Posts')]
final class CreatePostController extends AbstractController
{
    public function __construct(
        private readonly PostService $postService,
        private readonly BlogRepository $blogRepository,
    ) {
    }

    #[Route('blogs/{blogId}/posts', name: 'api_post_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreatePostRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Post utworzono',
        content: new Model(type: FullPost::class)
    )]
    #[IsGranted('ROLE_AUTHOR')]
    public function index(Uuid $blogId, #[MapRequestPayload] CreatePostRequest $request, #[CurrentUser] User $user, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $blog = $this->blogRepository->getOneById($blogId);
        $post = $this->postService->newPost($request, $user, $blog, $paginationQuery);
        return $this->json($post, Response::HTTP_CREATED);
    }
}
