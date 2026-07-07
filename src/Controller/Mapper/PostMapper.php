<?php declare(strict_types=1);

namespace App\Controller\Mapper;

use App\Controller\Response\Category;
use App\Controller\Response\Comment as CommentResponse;
use App\Controller\Response\FullPost;
use App\Controller\Response\PostStar;
use App\Controller\Response\SimplePost;
use App\Controller\Response\Tag as TagResponse;
use App\DTO\PostStar as PostStarDTO;
use App\DTO\Comment;
use App\Entity\Post;
use App\Entity\Tag;

class PostMapper
{
    public function mapComment(Comment $comment): CommentResponse
    {
        return new CommentResponse(
            $comment->id,
            $comment->content,
            $comment->likes,
            $comment->unlikes,
            $comment->authorEmail,
            $comment->createdAt,
            $comment->updatedAt,
        );
    }

    public function mapSimplePost(Post $post, PostStarDTO $postStar): SimplePost
    {
        $category = $post->category();
        $tags = array_map(
            fn (Tag $tag): TagResponse => new TagResponse($tag->id()->toString(), $tag->name()),
            $post->tags()->toArray()
        );

        return new SimplePost(
            $post->id()->toString(),
            $post->title(),
            substr($post->content(), 0, 100),
            $post->author()->email(),
            new Category($category->id()->toString(), $category->name()),
            $tags,
            $post->comments()->count(),
            new PostStar($postStar->total, $postStar->mean),
            $post->createdAt(),
            $post->updatedAt(),
        );
    }

    public function mapFullPost(Post $post, PostStarDTO $postStar, array $comments): FullPost
    {
        $category = $post->category();
        $tags = array_map(fn (Tag $tag): TagResponse => $tag->tag(), $post->tags()->toArray());

        return new FullPost(
            $post->id()->toString(),
            $post->title(),
            $post->content(),
            $post->author()->email(),
            new Category($category->id()->toString(), $category->name()),
            $tags,
            array_map(fn (Comment $comment): CommentResponse => $this->mapComment($comment), $comments),
            new PostStar($postStar->total, $postStar->mean),
            $post->createdAt(),
            $post->updatedAt(),
        );
    }
}
