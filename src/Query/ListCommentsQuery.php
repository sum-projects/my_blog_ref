<?php declare(strict_types=1);

namespace App\Query;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\Comment;
use App\Entity\Post;
use App\Repository\CommentRepository;
use Symfony\Component\Uid\Uuid;

final readonly class ListCommentsQuery
{
    public function __construct(
        private readonly CommentRepository $commentRepository,
        private readonly PostMapper $postMapper,
    ) {
    }

    public function get(Uuid $id, PaginationQuery $query): array
    {
        $comments = $this->commentRepository->getListBy($id, $query->offset(), $query->limit);
        return array_map(fn (\App\Entity\Comment $comment): Comment => $this->postMapper->mapComment($comment), $comments);
    }
}
