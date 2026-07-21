<?php declare(strict_types=1);

namespace App\App\Admin\Controller;

use App\Controller\Request\CreateCategoryRequest;
use App\Entity\Category;
use App\Service\CategoryService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/categories')]
#[OA\Tag('Category')]
final class CreateCategoryController extends AbstractController
{
    public function __construct(
        private readonly CategoryService $categoryService,
    ) {
    }

    #[Route('', name: 'api_category_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreateCategoryRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Kategorie utworzono',
        content: new Model(type: Category::class)
    )]
    #[IsGranted('ROLE_ADMIN')]
    public function index(#[MapRequestPayload] CreateCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->newCategory($request);
        return $this->json($category, Response::HTTP_CREATED);
    }
}
