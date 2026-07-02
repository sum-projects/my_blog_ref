<?php declare(strict_types=1);

namespace App\Service;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\CreatePostRequest;
use App\Controller\Request\PaginationQuery;
use App\Controller\Request\UpdatePostRequest;
use App\Controller\Response\FullPost;
use App\Entity\Post;
use App\Entity\User;
use App\Enum\PostStatus;
use App\Query\FullPostQuery;
use App\Repository\CommentRepository;
use App\Repository\PostRepository;
use App\Repository\PostStarRepository;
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
    ) {
    }

    public function newPost(CreatePostRequest $request, User $user, PaginationQuery $query): FullPost
    {
        $post = Post::new($request->title, $request->content, $user);
        $this->postRepository->save($post);
        $comments = $this->commentRepository->getListBy($post->id(), $query->offset(), $query->limit);

        $postStar = $this->postStarRepository->countForPost($post->id());

        return $this->postMapper->mapFullPost($post, $postStar, $comments);
    }

    public function updatePost(UpdatePostRequest $request, Uuid $id, PaginationQuery $query): FullPost
    {
        $post = $this->postRepository->getOneById($id);
        $post->change($request->toDTO());
        $this->postRepository->save($post);
        $comments = $this->commentRepository->getListBy($id, $query->offset(), $query->limit);

        $postStar = $this->postStarRepository->countForPost($post->id());

        return $this->postMapper->mapFullPost($post, $postStar, $comments);
    }

    public function archivePost(Uuid $id): bool
    {
        $post = $this->postRepository->getOneById($id);
        if ($post === null) {
            return false;
        }

        $post->archive();
        $this->postRepository->save($post);
        return true;
    }

    public function publishPost(Uuid $id): bool
    {
        $post = $this->postRepository->getOneById($id, PostStatus::Archived);
        if ($post === null) {
            return false;
        }

        $post->publish();
        $this->postRepository->save($post);
        return true;
    }
}
