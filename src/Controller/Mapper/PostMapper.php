<?php declare(strict_types=1);

namespace App\Controller\Mapper;

use App\Controller\Response\Comment as CommentResponse;
use App\Controller\Response\FullPost;
use App\Controller\Response\SimplePost;
use App\Entity\Comment;
use App\Entity\Post;

class PostMapper
{
    public function mapComment(Comment $comment): CommentResponse
    {
        return new CommentResponse(
            $comment->id()->toString(),
            $comment->content(),
            $comment->likes(),
            $comment->unlikes(),
            $comment->author()->email(),
            $comment->createdAt(),
            $comment->updatedAt()
        );
    }

    public function mapSimplePost(Post $post): SimplePost
    {
        return new SimplePost(
            $post->id()->toString(),
            $post->title(),
            substr($post->content(), 0, 100),
            $post->author()->email(),
            $post->comments()->count(),
            $post->createdAt(),
            $post->updatedAt()
        );
    }

    public function mapFullPost(Post $post, array $comments): FullPost
    {
        return new FullPost(
            $post->id()->toString(),
            $post->title(),
            $post->content(),
            $post->author()->email(),
            array_map(fn (Comment $comment): CommentResponse => $this->mapComment($comment), $comments),
            $post->createdAt(),
            $post->updatedAt()
        );
    }
}
