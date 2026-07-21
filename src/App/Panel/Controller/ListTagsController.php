<?php declare(strict_types=1);

namespace App\App\Panel\Controller;

use App\Entity\Tag;
use App\Repository\TagRepository;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ListTagsController extends AbstractController
{
    public function __construct(
        private TagRepository $tagRepository,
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
    public function index(): JsonResponse
    {
        $categories = $this->tagRepository->getList(); // Query
        return $this->json([
            'items' => $categories,
        ]);
    }
}
