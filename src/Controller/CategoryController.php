<?php declare(strict_types=1);

namespace App\Controller;

use App\Controller\Request\CreateCategoryRequest;
use App\Controller\Request\CreateCommentRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\Comment;
use App\Controller\Response\SwitchCategory;
use App\Entity\Category;
use App\Repository\CategoryRepository;
use App\Service\CategoryService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

#[Route('/api/categories')]
#[OA\Tag('Category')]
final class CategoryController extends AbstractController
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository,
        private readonly CategoryService $categoryService,
    ) {
    }

    #[Route('', name: 'api_category_list', methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Lista kategori',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'item',
                    type: 'array',
                    items: new OA\Items(ref: new Model(type: Category::class)),
                ),
            ]
        )
    )]
    public function list(#[MapQueryString] PaginationQuery $paginationQuery): JsonResponse
    {
        $categories = $this->categoryRepository->getList($paginationQuery->offset(), $paginationQuery->limit);
        return $this->json([
            'items' => $categories,
        ]);
    }

    #[Route('', name: 'api_category_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreateCategoryRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Kategorie utworzono',
        content: new Model(type: Category::class)
    )]
    #[IsGranted('ROLE_ADMIN')]
    public function create(#[MapRequestPayload] CreateCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->newCategory($request);
        return $this->json($category, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_category_switch_active', methods: ['POST'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Zmieniono aktywność kategori',
    )]
    #[OA\Response(
        response: Response::HTTP_BAD_REQUEST,
        description: 'Nie można dezaktywować kategorii, która jest używana w poście',
        content: new Model(type: SwitchCategory::class)
    )]
    public function activationSwitch(Uuid $id): JsonResponse
    {
        $switchCategory = $this->categoryService->activeSwitch($id);

        $code = $switchCategory->success ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST;
        return $this->json($switchCategory, $code);
    }
}
