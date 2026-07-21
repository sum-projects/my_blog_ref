<?php declare(strict_types=1);

namespace App\App\Portal\Controller;

use App\Controller\Request\PaginationQuery;
use App\Controller\Request\UpdateBlogRequest;
use App\Controller\Response\FullBlog;
use App\Entity\Blog;
use App\Entity\User;
use App\Service\BlogService;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;


#[Route('/api/blogs')]
#[OA\Tag('Blogs')]
class SwitchActivationBlogController extends AbstractController
{
    public function __construct(
        private BlogService $blogService,
    ) {
    }

    #[Route('/{id}/switch-active', name: 'api_blog_switch_active', methods: ['PUT'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Zmieniono aktywność bloga',
    )]
    #[OA\Response( response: Response::HTTP_NOT_FOUND, description: 'Post nie znaleziony')]
    public function index(Blog $blog, #[CurrentUser] User $user): JsonResponse
    {
        $switchActive = $this->blogService->switchActive($blog->id(), $user);
        if ($switchActive === true) {
            return $this->json(null, Response::HTTP_OK);
        }
        return $this->json($switchActive, Response::HTTP_NOT_FOUND);
    }
}
