<?php declare(strict_types=1);

namespace App\Query;

use App\Controller\Mapper\PostMapper;
use App\Controller\Response\FullPost;
use App\Repository\PostRepository;
use Symfony\Component\Uid\Uuid;

final readonly class FullPostQuery
{
    public function __construct(
        private PostRepository $postRepository,
        private PostMapper $postMapper,
    ) {
    }

    public function get(Uuid $id): ?FullPost
    {
        $post = $this->postRepository->getOneById($id);

        if ($post === null) {
            return null;
        }

        return $this->postMapper->mapFullPost($post);
    }

}
