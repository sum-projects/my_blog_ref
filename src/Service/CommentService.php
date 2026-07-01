<?php declare(strict_types=1);

namespace App\Service;

use App\Controller\Mapper\PostMapper;
use App\Controller\Request\CreateCommentRequest;
use App\Controller\Request\CreatePostRequest;
use App\Controller\Response\Comment;
use App\Controller\Response\FullPost;
use App\Entity\Comment as CommentEntity;
use App\Entity\Post;
use App\Entity\User;
use App\Repository\CommentRepository;
use App\Repository\PostRepository;
use Symfony\Component\Uid\Uuid;

class CommentService
{
    public function __construct(
        private PostRepository $postRepository,
        private CommentRepository $commentRepository,
        private PostMapper $postMapper,

    ) {
    }

    public function newComment(CreateCommentRequest $request, User $user, Uuid $postId): Comment
    {
        $post = $this->postRepository->getOneById($postId);
        $comment = CommentEntity::new($request->content, $user, $post);
        $this->commentRepository->save($comment);

        return $this->postMapper->mapComment($comment);
    }

    public function likeComment(Uuid $id): Comment
    {
        $comment = $this->commentRepository->getOneBy($id);
        $comment->addLike();
        $this->commentRepository->save($comment);

        return $this->postMapper->mapComment($comment);
    }

    public function unlikeComment(Uuid $id): Comment
    {
        $comment = $this->commentRepository->getOneBy($id);
        $comment->addUnlike();
        $this->commentRepository->save($comment);

        return $this->postMapper->mapComment($comment);
    }

    public function archiveComment(Uuid $id): bool
    {
        $comment = $this->commentRepository->getOneBy($id);

        if ($comment === null) {
            return false;
        }

        $comment->archive();
        $this->commentRepository->save($comment);
        return true;
    }

    public function publishComment(Uuid $id): bool
    {
        $comment = $this->commentRepository->getOneBy($id);

        if ($comment === null) {
            return false;
        }

        $comment->publish();
        $this->commentRepository->save($comment);
        return true;
    }
}
