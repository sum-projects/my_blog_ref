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
use App\DTO\SimplePost as SimplePostDTO;
use App\DTO\FullPost as FullPostDTO;
use App\DTO\Tag as TagDTO;
use App\Entity\Tag;

final readonly class PostMapper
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

    public function mapSimplePost(SimplePostDTO $post, PostStarDTO $postStar): SimplePost
    {
        $category = $post->category;
        $tags = array_map(
            fn (TagDTO $tag): TagResponse => new TagResponse($tag->id, $tag->name),
            $post->tags
        );

        return new SimplePost(
            $post->id,
            $post->title,
            substr($post->content, 0, 100),
            $post->authorEmail,
            new Category($category->id, $category->name),
            $tags,
            $post->commentCount,
            new PostStar($postStar->total, $postStar->mean),
            $post->createdAt,
            $post->updatedAt,
        );
    }

    public function mapFullPost(FullPostDTO $post): FullPost
    {
        $category = $post->category;
        $tags = array_map(fn (TagDTO $tag): TagResponse => new TagResponse($tag->id, $tag->name), $post->tags);

        return new FullPost(
            $post->id,
            $post->title,
            $post->content,
            $post->authorEmail,
            $post->blogUrl,
            $post->blogTitle,
            new Category($category->id, $category->name),
            $tags,
            array_map(fn (Comment $comment): CommentResponse => $this->mapComment($comment), $post->comments),
            new PostStar($post->star->total, $post->star->mean),
            $post->createdAt,
            $post->updatedAt,
        );
    }
}
