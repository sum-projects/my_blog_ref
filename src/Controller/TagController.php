<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Request\CreateCategoryRequest;
use App\Controller\Request\CreateTagRequest;
use App\Entity\Category;
use App\Entity\Tag;
use App\Repository\TagRepository;
use App\Service\TagService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/tags')]
#[OA\Tag('Tags')]
final class TagController extends AbstractController
{
    public function __construct(
        private TagRepository $tagRepository,
        private TagService $tagService,
    ) {
    }

    #[Route('', name: 'api_tag_list', methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Lista tagów',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'item',
                    type: 'array',
                    items: new OA\Items(ref: new Model(type: Tag::class)),
                ),
            ]
        )
    )]
    public function list(): JsonResponse
    {
        $categories = $this->tagRepository->getList();
        return $this->json([
            'items' => $categories,
        ]);
    }

    #[Route('', name: 'api_tag_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreateTagRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Tag utworzono',
        content: new Model(type: Tag::class)
    )]
    #[IsGranted('ROLE_USER')]
    public function create(#[MapRequestPayload] CreateTagRequest $request): JsonResponse
    {
        $category = $this->tagService->newTag($request);
        return $this->json($category, Response::HTTP_CREATED);
    }
}
