<?php declare(strict_types=1);

namespace App\Query;

use App\Controller\Mapper\BlogMapper;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\FullBlog;
use App\DTO\Category;
use App\DTO\FullBlog as FullBlogDTO;
use App\DTO\SimplePost;
use App\DTO\Tag as TagDTO;
use App\Entity\Post;
use App\Entity\Tag;
use App\Repository\BlogRepository;
use App\Repository\CommentRepository;
use App\Repository\PostRepository;
use App\Repository\PostStarRepository;
use Symfony\Component\Uid\Uuid;

final readonly class FullBlogQuery
{
    public function __construct(
        private BlogRepository $blogRepository,
        private PostRepository $postRepository,
        private BlogMapper $blogMapper,
        private CommentRepository $commentRepository,
        private PostStarRepository $postStarRepository,
    ) {
    }

    public function get(Uuid $id, PaginationQuery $query): ?FullBlog
    {
        $blog = $this->blogRepository->getOneActiveById($id);
        $posts = $this->postRepository->getListByBlog($id, $query->offset(), $query->limit);

        if (null === $blog) {
            return null;
        }

        $blogDTO = new FullBlogDTO(
            $blog->id()->toString(),
            $blog->title(),
            $blog->description(),
            $blog->owner()->email(),
            array_map(fn (Post $post) => new SimplePost(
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
                $this->commentRepository->countForPost($post->id()),
                $this->postStarRepository->countForPost($id),
                $post->createdAt(),
                $post->updatedAt(),
            ), $posts),
            new Category(
                $blog->category()->id()->toString(),
                $blog->category()->name(),
            ),
            array_map(fn (Tag $tag) => new TagDTO(
                $tag->id()->toString(),
                $tag->name(),
            ), $blog->tags()->toArray()),
            $blog->createdAt(),
            $blog->updatedAt(),
        );

        return $this->blogMapper->mapFullBlog($blogDTO);
    }
}

