<?php declare(strict_types=1);

namespace App\Query;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\FullPost;
use App\DTO\Category;
use App\DTO\Comment as CommentDTO;
use App\DTO\FullPost as FullPostDTO;
use App\DTO\PostStar;
use App\DTO\Tag as TagDTO;
use App\Entity\Comment;
use App\Entity\Tag;
use App\Repository\CommentRepository;
use App\Repository\CommentVoteRepository;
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
        private CommentVoteRepository $commentVoteRepository,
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


        $postDTO = new FullPostDTO(
            $post->id()->toString(),
            $post->title(),
            $post->content(),
            $post->author()->email(),
            new Category(
                $post->category()->id()->toString(),
                $post->category()->name(),
            ),
            array_map(fn (Tag $tag) => new TagDTO(
                $tag->id()->toString(),
                $tag->name(),
            ), $post->tags()->toArray()),
            $comments,
//            array_map(fn (Comment $comment) => new CommentDTO(
//                $comment->id()->toString(),
//                $comment->content(),
//                $this->commentVoteRepository->countLikes($comment->id()),
//                $this->commentVoteRepository->countUnlikes($comment->id()),
//                $comment->author()->email(),
//                $comment->createdAt(),
//                $comment->updatedAt(),
//            ), $comments),
            $postStar,
            $post->createdAt(),
            $post->updatedAt(),
        );
        return $this->postMapper->mapFullPost($postDTO);
    }

}
