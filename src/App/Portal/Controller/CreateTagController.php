<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Controller\Request\CreateTagRequest;
use App\Entity\Tag;
use App\Service\TagService;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[OA\Tag('Tags')]
final class CreateTagController extends AbstractController
{
    public function __construct(
        private TagService $tagService,
    ) {
    }

    #[Route('', name: 'api_tag_create', methods: ['POST'])]
    #[OA\RequestBody(required: true, content: new Model(type: CreateTagRequest::class))]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Tag utworzono',
        content: new Model(type: Tag::class)
    )]
    #[IsGranted('ROLE_USER')]
    public function index(#[MapRequestPayload] CreateTagRequest $request): JsonResponse
    {
        $category = $this->tagService->newTag($request);
        return $this->json($category, Response::HTTP_CREATED);
    }
}
