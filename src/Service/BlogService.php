<?php declare(strict_types=1);

namespace App\Service;

use App\Controller\Mapper\BlogMapper;
use App\Controller\Request\CreateBlogRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Response\FullBlog;
use App\DTO\Category;
use App\DTO\ChangeBlog;
use App\DTO\FullBlog as FullBlogDTO;
use App\DTO\SimplePost;
use App\DTO\Tag as TagDTO;
use App\Entity\Blog;
use App\Entity\Post;
use App\Entity\Tag;
use App\Entity\User;
use App\Exception\BlogException;
use App\Exception\CategoryException;
use App\Exception\TagException;
use App\Repository\BlogRepository;
use App\Repository\CategoryRepository;
use App\Repository\CommentRepository;
use App\Repository\PostRepository;
use App\Repository\PostStarRepository;
use App\Repository\TagRepository;
use Symfony\Component\Uid\Uuid;

final readonly class BlogService
{
    public function __construct(
        private BlogRepository $blogRepository,
        private CategoryRepository $categoryRepository,
        private TagRepository $tagRepository,
        private CommentRepository $commentRepository,
        private PostStarRepository $postStarRepository,
        private BlogMapper $blogMapper,
        private PostRepository $postRepository,
    ) {
    }

    public function newBlog(CreateBlogRequest $request, User $user, PaginationQuery $query): ?FullBlog
    {
        $usersBlogs = $this->blogRepository->countBlogsForUser($user->id());

        if ($usersBlogs > 3) {
            return null;
        }

        $category = $this->categoryRepository->getOneBy($request->categoryId);
        $blog = Blog::new($request->title, $request->description, $user, $category);

        foreach ($request->tagsId as $tagId) {
            $tag = $this->tagRepository->getOneBy($tagId);

            if ($tag === null) {
                throw TagException::tagMustExist($tagId);
            }

            $blog->addTag($tag);
        }

        $this->blogRepository->save($blog);

        $posts = $this->postRepository->getListByBlog($blog->id(), $query->offset(), $query->limit);

        return $this->buildFullBlog($blog, $posts);
    }

    public function updateBlog(ChangeBlog $changeBlog, Uuid $id, User $user, PaginationQuery $query): ?FullBlog
    {
        $category = null;

        if ($changeBlog->categoryId !== null) {
            $category = $this->categoryRepository->getOneBy($changeBlog->categoryId);
            if ($category === null) {
                throw CategoryException::categoryMustExist($changeBlog->categoryId);
            }
        }

        $blog = $this->blogRepository->getOneActiveById($id);
        if ($blog === null) {
            throw BlogException::blogNotFound($id);
        }

        $blog->change($user, $changeBlog, $category);
        $this->blogRepository->save($blog);

        $posts = $this->postRepository->getListByBlog($blog->id(), $query->offset(), $query->limit);

        return $this->buildFullBlog($blog, $posts);
    }

    public function switchActive(Uuid $blogId, User $user): bool
    {
        $blog = $this->blogRepository->getOneById($blogId);

        if ($blog === null) {
            return false;
        }

        $blog->switchActive($user);
        $this->blogRepository->save($blog);
        return true;
    }

    /**
     * @param array<Post> $posts
     */
    private function buildFullBlog(Blog $blog, array $posts): FullBlog
    {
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
                $this->postStarRepository->countForPost($post->id()),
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
