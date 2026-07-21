<?php declare(strict_types=1);

namespace App\App\Panel\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
#[OA\Tag('Category')]
final class ListCategoryController extends AbstractController
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository,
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
    public function index(): JsonResponse
    {
        $categories = $this->categoryRepository->getList();
        return $this->json([
            'items' => $categories,
        ]);
    }
}
