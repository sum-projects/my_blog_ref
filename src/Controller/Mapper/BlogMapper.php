<?php declare(strict_types=1);

namespace App\Controller\Mapper;

use App\Controller\Response\Category;
use App\Controller\Response\FullBlog;
use App\Controller\Response\SimpleBlog;
use App\Controller\Response\SimplePost as SimplePostRespomse;
use App\Controller\Response\Tag as TagResponse;
use App\DTO\SimplePost;
use App\DTO\SimpleBlog as SimpleBlogDTO;
use App\DTO\FullBlog as FullBlogDTO;
use App\DTO\Tag as TagDTO;
use App\Entity\Tag;
use App\Repository\PostRepository;
use App\Repository\PostStarRepository;
use Symfony\Component\Uid\Uuid;

final readonly class BlogMapper
{
    public function __construct(
        private PostMapper $postMapper,
        private PostStarRepository $postStarRepository,
    ) {
    }

    public function mapSimpleBlog(SimpleBlogDTO $blog): SimpleBlog
    {
        return new SimpleBlog(
            $blog->id,
            $blog->title,
            substr($blog->description, 0, 100),
            $blog->ownerEmail,
            $blog->postCount,
            $blog->meanPostStar,
            $blog->commentCount,
            $blog->createdAt,
            $blog->updatedAt,
        );
    }

    public function mapFullBlog(FullBlogDTO $blog): FullBlog
    {
        $category = $blog->category;
        $tags = array_map(fn (TagDTO $tag): TagResponse => new TagResponse($tag->id, $tag->name), $blog->tags);

        return new FullBlog(
            $blog->id,
            $blog->title,
            $blog->description,
            $blog->ownerEmail,
            array_map(fn (SimplePost $post): SimplePostRespomse => $this->postMapper->mapSimplePost(
                $post,
                $this->postStarRepository->countForPost(Uuid::fromString($post->id))
            ), $blog->posts),
            new Category($category->id, $category->name),
            $tags,
            $blog->createdAt,
            $blog->updatedAt,
        );
    }
}
