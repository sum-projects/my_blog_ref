<?php declare(strict_types=1);

namespace App\Repository;

use App\Entity\Comment;
use App\DTO\Comment as CommentDTO;
use App\Entity\CommentVote;
use App\Enum\CommentVote as CommentVoteEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * @extends ServiceEntityRepository<Comment>
 */
class CommentRepository extends ServiceEntityRepository
{
    private const COMMENT_LIMIT = 20;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }

    public function countForPost(Uuid $postId): int
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->where('c.post = :postId')
            ->setParameter('postId', $postId, UuidType::NAME)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function save(Comment $comment): void
    {
        $this->getEntityManager()->persist($comment);
        $this->getEntityManager()->flush();
    }

    public function getOneBy(Uuid $commentId): ?Comment
    {
        return $this->createQueryBuilder('c')
            ->select('c')
            ->where('c.id = :id')
            ->setParameter('id', $commentId, UuidType::NAME)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getListBy(Uuid $postId, int $offset, int $limit): array
    {
        $results = $this->createQueryBuilder('c')
            ->select([
                'c AS comment',
                'SUM(CASE WHEN cv.vote = :like THEN 1 ELSE 0 END) AS likes',
                'SUM(CASE WHEN cv.vote = :unlike THEN 1 ELSE 0 END) AS unlikes',
                '(likes + unlikes) AS total',
            ])
            ->leftJoin('c.votes', 'cv')
            ->where('c.post = :post')
            ->setParameter('post', $postId, UuidType::NAME)
            ->setParameter('like', CommentVoteEnum::LIKE)
            ->setParameter('unlike', CommentVoteEnum::UNLIKE)
            ->groupBy('c.id')
            ->orderBy('total', 'DESC')
            ->addOrderBy('c.createdAt', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return array_map(
            static function (array $row): CommentDTO {
                /** @var Comment $comment */
                $comment = $row['comment'];

                return new CommentDTO(
                    $comment->id()->toString(),
                    $comment->content(),
                    (int) $row['likes'],
                    (int) $row['unlikes'],
                    $comment->author()->email(),
                    $comment->createdAt(),
                    $comment->updatedAt(),
                );
            },
            $results
        );
    }

    //    /**
    //     * @return Comment[] Returns an array of Comment objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Comment
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
