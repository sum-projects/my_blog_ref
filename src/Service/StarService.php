<?php declare(strict_types=1);

namespace App\Service;

use App\Controller\Request\PostStarRequest;
use App\Entity\PostStar;
use App\Entity\User;
use App\Repository\PostRepository;
use App\Repository\PostStarRepository;
use Symfony\Component\Uid\Uuid;

final readonly class StarService
{
    public function __construct(
        private PostRepository $postRepository,
        private PostStarRepository $postStarRepository,
    ) {
    }

    public function handle(PostStarRequest $request, User $user, Uuid $postId): bool
    {
        $post = $this->postRepository->getOneById($postId);
        if ($post === null) {
            return false;
        }

        $star = $this->postStarRepository->getOneBy($user->id(), $postId);
        if ($star === null) {
            $star = PostStar::new($request->stars, $post, $user);
        } else {
            $star->change($request->stars);
        }

        $this->postStarRepository->save($star);
        return true;
    }
}
