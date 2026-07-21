<?php declare(strict_types=1);

namespace App\App\Admin\Controller;

use App\Controller\Response\SwitchCategory;
use App\Service\CategoryService;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OA;
use Symfony\Component\Uid\Uuid;

#[Route('/api/categories')]
#[OA\Tag('Category')]
final class SwitchActivationCategoryController extends AbstractController
{
    public function __construct(
        private readonly CategoryService $categoryService,
    ) {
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
    public function index(Uuid $id): JsonResponse
    {
        $switchCategory = $this->categoryService->activeSwitch($id);

        $code = $switchCategory->success ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST;
        return $this->json($switchCategory, $code);
    }
}
