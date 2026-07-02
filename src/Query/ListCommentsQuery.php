<?php declare(strict_types=1);

namespace App\Query;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\Comment;
use App\Entity\Post;
use App\Repository\CommentRepository;
use App\Repository\CommentVoteRepository;
use Symfony\Component\Uid\Uuid;

final readonly class ListCommentsQuery
{
    public function __construct(
        private readonly CommentRepository $commentRepository,
        private readonly PostMapper $postMapper,
        private readonly CommentVoteRepository $commentVoteRepository,
    ) {
    }

    public function get(Uuid $id, PaginationQuery $query): array
    {
        $comments = $this->commentRepository->getListBy($id, $query->offset(), $query->limit);

        return array_map(fn (\App\Entity\Comment $comment): Comment => $this->postMapper->mapComment($comment), $comments);
    }
}
