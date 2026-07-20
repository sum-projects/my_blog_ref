<?php declare(strict_types=1);

namespace App\Repository;

use App\Entity\Comment;
use App\DTO\Comment as CommentDTO;
use App\Entity\CommentVote;
use App\Enum\CommentVote as CommentVoteEnum;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\ParameterType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;
use Doctrine\DBAL\Connection;

/**
 * @extends ServiceEntityRepository<Comment>
 */
class CommentRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry,
        private readonly Connection $connection,
    ) {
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
        $sql = <<<SQL
    SELECT
        c.id AS id,
        c.content,
        u.email,
        c.created_at,
        c.updated_at,

        SUM(cv.vote = 1) AS likes,
        SUM(cv.vote = 2) AS unlikes,
        COUNT(cv.id) AS total

    FROM comment c

    LEFT JOIN comment_vote cv
        ON cv.comment_id = c.id

    INNER JOIN user u
        ON u.id = c.author_id

    WHERE c.post_id = ?

    GROUP BY c.id

    ORDER BY total DESC,
             c.created_at DESC

    LIMIT ?, ?
    SQL;

        $rows = $this->connection->fetchAllAssociative(
            $sql,
            [
                $postId->toBinary(),
                $offset,
                $limit,
            ],
            [
                ParameterType::BINARY,
                ParameterType::INTEGER,
                ParameterType::INTEGER,
            ]
        );

        return array_map(
            static fn(array $row) => new CommentDTO(
                Uuid::fromBinary($row['id'])->toString(),
                $row['content'],
                (int) $row['likes'],
                (int) $row['unlikes'],
                $row['email'],
                new DateTimeImmutable($row['created_at']),
                new DateTimeImmutable($row['updated_at']),
            ),
            $rows
        );
    }

    public function countForBlog(Uuid $blogId): int
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->leftJoin('c.post', 'p')
            ->where('p.blog = :blogId')
            ->setParameter('blogId', $blogId, UuidType::NAME)
            ->getQuery()
            ->getSingleScalarResult();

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
