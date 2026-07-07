<?php declare(strict_types=1);

namespace App\Service;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Request\UpdatePostRequest;
use App\Controller\Response\FullPost;
use App\Entity\Post;
use App\Entity\Tag;
use App\Entity\User;
use App\Enum\PostStatus;
use App\Exception\AuthorizationException;
use App\Exception\CategoryException;
use App\Exception\TagException;
use App\Query\FullPostQuery;
use App\Repository\CategoryRepository;
use App\Repository\CommentRepository;
use App\Repository\PostRepository;
use App\Repository\PostStarRepository;
use App\Repository\TagRepository;
use LogicException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

class PostService
{
    public function __construct(
        private readonly PostRepository $postRepository,
        private PostMapper $postMapper,
        private readonly CommentRepository $commentRepository,
        private readonly PostStarRepository $postStarRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly TagRepository $tagRepository,
    ) {
    }

    public function newPost(CreatePostRequest $request, User $user, PaginationQuery $query): FullPost
    {
        $category = $this->categoryRepository->getOnyBy($request->categoryId);
        if ($category === null) {
            throw CategoryException::categoryMustExist($request->categoryId);
        }

        $post = Post::new($request->title, $request->content, $user, $category);
        $this->postRepository->save($post);
        $comments = $this->commentRepository->getListBy($post->id(), $query->offset(), $query->limit);

        foreach ($request->tagsId as $tagId) {
            $tag = $this->tagRepository->getOnyBy($tagId);

            if ($tag === null) {
                throw TagException::tagMustExist($tagId);
            }

            $post->addTag($tag);
        }

        $postStar = $this->postStarRepository->countForPost($post->id());

        return $this->postMapper->mapFullPost($post, $postStar, $comments);
    }

    public function updatePost(UpdatePostRequest $request, Uuid $id, PaginationQuery $query): FullPost
    {
        $category = $this->categoryRepository->getOnyBy($request->categoryId);
        if ($category === null) {
            throw CategoryException::categoryMustExist($request->categoryId);
        }

        $post = $this->postRepository->getOneById($id);
        $post->change($request->toDTO(), $category);
        $this->postRepository->save($post);
        $comments = $this->commentRepository->getListBy($id, $query->offset(), $query->limit);

        foreach ($request->tagsId as $tagId) {
            $tag = $this->tagRepository->getOnyBy($tagId);

            if ($tag === null) {
                throw TagException::tagMustExist($tagId);
            }

            $post->addTag($tag);
        }

        $postStar = $this->postStarRepository->countForPost($post->id());

        return $this->postMapper->mapFullPost($post, $postStar, $comments);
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
