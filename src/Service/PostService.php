<?php declare(strict_types=1);

namespace App\Service;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Request\UpdatePostRequest;
use App\Controller\Response\FullPost;
use App\DTO\Category;
use App\DTO\ChangeBlog;
use App\DTO\ChangePost;
use App\DTO\Comment as CommentDTO;
use App\DTO\FullPost as FullPostDTO;
use App\DTO\Tag as TagDTO;
use App\Entity\Blog;
use App\Entity\Comment;
use App\Entity\Post;
use App\Entity\Tag;
use App\Entity\User;
use App\Enum\PostStatus;
use App\Exception\AuthorizationException;
use App\Exception\CategoryException;
use App\Exception\PostException;
use App\Exception\TagException;
use App\Query\FullPostQuery;
use App\Repository\CategoryRepository;
use App\Repository\CommentRepository;
use App\Repository\CommentVoteRepository;
use App\Repository\PostRepository;
use App\Repository\PostStarRepository;
use App\Repository\TagRepository;
use LogicException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Uid\Uuid;

final readonly class PostService
{
    public function __construct(
        private PostRepository $postRepository,
        private PostMapper $postMapper,
        private CommentRepository $commentRepository,
        private PostStarRepository $postStarRepository,
        private CategoryRepository $categoryRepository,
        private TagRepository $tagRepository,
        private CommentVoteRepository $commentVoteRepository,
        private UrlGeneratorInterface $urlGenerator,
    ) {
    }

    public function newPost(CreatePostRequest $request, User $user, Blog $blog, PaginationQuery $query): FullPost
    {
        $category = $this->categoryRepository->getOnyBy($request->categoryId);
        if ($category === null) {
            throw CategoryException::categoryMustExist($request->categoryId);
        }

        $post = Post::new($request->title, $request->content, $user, $blog, $category);
        $this->postRepository->save($post);
        $comments = $this->commentRepository->getListBy($post->id(), $query->offset(), $query->limit);

        foreach ($request->tagsId as $tagId) {
            $tag = $this->tagRepository->getOnyBy(Uuid::fromString($tagId));

            if ($tag === null) {
                throw TagException::tagMustExist($tagId);
            }

            $post->addTag($tag);
        }

        $postStar = $this->postStarRepository->countForPost($post->id());

        $postDTO = new FullPostDTO(
            $post->id()->toString(),
            $post->title(),
            $post->content(),
            $post->author()->email(),
            $this->urlGenerator->generate('api_blog_show', ['id' => $post->blog()->id()->toString()]),
            $post->blog()->title(),
            new Category(
                $post->category()->id()->toString(),
                $post->category()->name(),
            ),
            array_map(fn (Tag $tag) => new TagDTO(
                $tag->id()->toString(),
                $tag->name(),
            ), $post->tags()->toArray()),
            array_map(fn (Comment $comment) => new CommentDTO(
                $comment->id()->toString(),
                $comment->content(),
                $this->commentVoteRepository->countLikes($comment->id()),
                $this->commentVoteRepository->countUnlikes($comment->id()),
                $comment->author()->email(),
                $comment->createdAt(),
                $comment->updatedAt(),
            ), $comments),
            $postStar,
            $post->createdAt(),
            $post->updatedAt(),
        );

        $this->postRepository->save($post);
        return $this->postMapper->mapFullPost($postDTO);
    }

    public function updatePost(ChangePost $changePost, Uuid $id, PaginationQuery $query): FullPost
    {
        $category = $this->categoryRepository->getOnyBy($changePost->category);
        if ($category === null) {
            throw CategoryException::categoryMustExist($changePost->category);
        }

        $post = $this->postRepository->getOneById($id);
        if ($post === null) {
            throw PostException::postNotFound($id);
        }

        $post->change($changePost, $category);
        $this->postRepository->save($post);
        $comments = $this->commentRepository->getListBy($id, $query->offset(), $query->limit);

        $postStar = $this->postStarRepository->countForPost($post->id());

        $postDTO = new FullPostDTO(
            $post->id()->toString(),
            $post->title(),
            $post->content(),
            $post->author()->email(),
            $this->urlGenerator->generate('api_blog_show', ['id' => $post->blog()->id()->toString()]),
            $post->blog()->title(),
            new Category(
                $post->category()->id()->toString(),
                $post->category()->name(),
            ),
            array_map(fn (Tag $tag) => new TagDTO(
                $tag->id()->toString(),
                $tag->name(),
            ), $post->tags()->toArray()),
            array_map(fn (Comment $comment) => new CommentDTO(
                $comment->id()->toString(),
                $comment->content(),
                $this->commentVoteRepository->countLikes($comment->id()),
                $this->commentVoteRepository->countUnlikes($comment->id()),
                $comment->author()->email(),
                $comment->createdAt(),
                $comment->updatedAt(),
            ), $comments),
            $postStar,
            $post->createdAt(),
            $post->updatedAt(),
        );

        $this->postRepository->save($post);
        return $this->postMapper->mapFullPost($postDTO);
    }

    public function archivePost(Uuid $id, User $user): bool
    {
        $post = $this->postRepository->getOneById($id);
        if ($post === null) {
            return false;
        }

        $post->archive($user);
        $this->postRepository->save($post);
        return true;
    }

    public function publishPost(Uuid $id, User $user): bool
    {
        $post = $this->postRepository->getOneById($id, PostStatus::Archived);
        if ($post === null) {
            return false;
        }

        $post->publish($user);
        $this->postRepository->save($post);
        return true;
    }

    public function authorizePost(Uuid $id, User $user): bool
    {
        $post = $this->postRepository->getOneById($id, PostStatus::Draft);
        if ($post === null) {
            return false;
        }

        try {
            $post->authorize($user);
        } catch (AuthorizationException) {
            return false;
        }


        $this->postRepository->save($post);
        return true;
    }
}
