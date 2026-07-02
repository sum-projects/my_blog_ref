<?php declare(strict_types=1);

namespace App\Query;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\SimplePost;
use App\Entity\Post;
use App\Repository\PostRepository;
use App\Repository\PostStarRepository;

final readonly class ListPostsQuery
{
    public function __construct(
        private PostRepository $postRepository,
        private PostMapper $postMapper,
        private PostStarRepository $postStarRepository,
    ) {
    }

    public function get(PaginationQuery $query): array
    {
        $posts = $this->postRepository->getList($query->offset(), $query->limit);
        return array_map(
            fn (Post $post): SimplePost => $this->postMapper->mapSimplePost(
                $post,
                $this->postStarRepository->countForPost($post->id())
            ),
            $posts
        );
    }


}
