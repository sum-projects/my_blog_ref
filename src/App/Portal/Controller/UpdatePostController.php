<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Controller\Request\PaginationQuery;
use App\Controller\Request\UpdatePostRequest;
use App\Controller\Response\FullPost;
use App\Entity\Post;
use App\Security\Voter\PostVoter;
use App\Service\PostService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/')]
#[OA\Tag('Posts')]
final class UpdatePostController extends AbstractController
{
    public function __construct(
        private readonly PostService $postService,
    ) {
    }

    #[Route('posts/{id}', name: 'api_post_update', methods: ['PUT'])]
    #[OA\RequestBody(required: true, content: new Model(type: UpdatePostRequest::class))]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Post aktualizowano',
        content: new Model(type: FullPost::class)
    )]
    #[IsGranted(PostVoter::EDIT, 'post')]
    public function index(#[MapRequestPayload] UpdatePostRequest $request, Post $post, #[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $updatePost = $this->postService->updatePost($request->toDTO(), $post->id(), $paginationQuery);
        return $this->json($updatePost, Response::HTTP_OK);
    }
}
