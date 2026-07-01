<?php declare(strict_types=1);

namespace App\Query;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\SimplePost;
use App\Entity\Post;
use App\Repository\PostRepository;

final readonly class ListPostsQuery
{
    public function __construct(
        private PostRepository $postRepository,
        private PostMapper $postMapper,
    ) {
    }

    public function get(PaginationQuery $query): array
    {
        $posts = $this->postRepository->getList($query->offset(), $query->limit);
        return array_map(fn (Post $post): SimplePost => $this->postMapper->mapSimplePost($post), $posts);
    }


}
