<?php declare(strict_types=1);

namespace App\Query;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\FullPost;
use App\Repository\CommentRepository;
use App\Repository\PostRepository;
use App\Repository\PostStarRepository;
use Symfony\Component\Uid\Uuid;

final readonly class FullPostQuery
{
    public function __construct(
        private PostRepository $postRepository,
        private PostMapper $postMapper,
        private CommentRepository $commentRepository,
        private PostStarRepository $postStarRepository,
    ) {
    }

    public function get(Uuid $id, PaginationQuery $query): ?FullPost
    {
        $post = $this->postRepository->getOneById($id);
        $comments = $this->commentRepository->getListBy($id, $query->offset(), $query->limit);

        if ($post === null) {
            return null;
        }

        $postStar = $this->postStarRepository->countForPost($id);

        return $this->postMapper->mapFullPost($post, $postStar, $comments);
    }

}
