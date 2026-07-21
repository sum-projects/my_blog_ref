<?php declare(strict_types=1);

namespace App\Query;

use App\Controller\Mapper\BlogMapper;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\SimpleBlog;
use App\Controller\Response\SimplePost;
use App\DTO\Category;
use App\DTO\SimpleBlog as SimpleBlogDTO;
use App\DTO\SimplePost as SimplePostDTO;
use App\DTO\Tag as TagDTO;
use App\Entity\Blog;
use App\Entity\Post;
use App\Entity\Tag;
use App\Repository\BlogRepository;
use App\Repository\CommentRepository;
use App\Repository\PostRepository;
use App\Repository\PostStarRepository;

class ListBlogsQuery
{
    public function __construct(
        private BlogRepository $blogRepository,
        private BlogMapper $blogMapper,
        private PostRepository $postRepository,
        private CommentRepository $commentRepository,
        private PostStarRepository $postStarRepository,
    ) {
    }

    public function get(PaginationQuery $query): array
    {
        $blogs = $this->blogRepository->getList($query->offset(), $query->limit);
        return array_map(
            fn (Blog $blog): SimpleBlog => $this->blogMapper->mapSimpleBlog(
                new SimpleBlogDTO(
                    $blog->id()->toString(),
                    $blog->title(),
                    $blog->description(),
                    $blog->owner()->email(),
                    $this->postRepository->countForBlog($blog->id()),
                    round($this->postStarRepository->meanForBlog($blog->id()) ?? 0, 2),
                    $this->commentRepository->countForBlog($blog->id()),
                    $blog->createdAt(),
                    $blog->updatedAt(),
                )
            ),
            $blogs
        );
    }
}
