<?php declare(strict_types=1);

namespace App\Controller;

use App\Entity\Post;
use App\Entity\User;
use LogicException;
use Nelmio\ApiDocBundle\Attribute\Model;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/api')]
#[OA\Tag('Auth')]
final class AuthController extends AbstractController
{
    #[Route('/login_check', name: 'api_login_check', methods: ['POST'])]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'email', type: 'string', example: 'admin@blog.com'),
                new OA\Property(property: 'password', type: 'string', example: 'qwe'),
            ]
        )
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Token JWT',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'token', type: 'string'),
            ]
        )
    )]
    #[OA\Response(
        response: Response::HTTP_UNAUTHORIZED,
        description: 'Nie udane logowanie',
    )]
    public function login(): never
    {
        throw new LogicException('Cannot be use');
    }

    #[Route('/me', name: 'api_me', methods: ['GET'])]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Aktualny użytkownik',
        content: new Model(type: User::class, groups: ['user:me'])
    )]
    #[OA\Response(
        response: Response::HTTP_UNAUTHORIZED,
        description: 'Nie udane logowanie',
    )]
    public function me(): JsonResponse
    {
        return $this->json($this->getUser(), context: ['groups' => ['user:me']]);
    }

//    #[Route('/me')]
//    public function me(): JsonResponse
//    {
//        return $this->json([
//            'user' => $this->getUser()?->getUserIdentifier(),
//        ]);
//    }
}


