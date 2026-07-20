<?php

namespace App\Repository;

use App\Controller\Response\CommentVotes;
use App\Entity\CommentVote;
use App\Enum\CommentVote as CommentVoteEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Types\UuidType;

/**
 * @extends ServiceEntityRepository<CommentVote>
 */
class CommentVoteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CommentVote::class);
    }

    public function save(CommentVote $vote): void
    {
        $this->getEntityManager()->persist($vote);
        $this->getEntityManager()->flush();
    }

    public function getOneBy($userId, $commentId): ?CommentVote
    {
        return $this->createQueryBuilder('v')
            ->select('v')
            ->where('v.comment = :commentId')
            ->andWhere('v.author = :userId')
            ->setParameter('commentId', $commentId, UuidType::NAME)
            ->setParameter('userId', $userId, UuidType::NAME)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function countLikes($commentId): int
    {
        return (int)  $this->createQueryBuilder('v')
            ->select('COUNT(v)')
            ->where('v.comment = :commentId')
            ->andWhere('v.vote = :like')
            ->setParameter('commentId', $commentId, UuidType::NAME)
            ->setParameter('like', CommentVoteEnum::LIKE)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countUnlikes($commentId): int
    {
        return (int)  $this->createQueryBuilder('v')
            ->select('COUNT(v)')
            ->where('v.comment = :commentId')
            ->andWhere('v.vote = :unlike')
            ->setParameter('commentId', $commentId, UuidType::NAME)
            ->setParameter('unlike', CommentVoteEnum::UNLIKE)
            ->getQuery()
            ->getSingleScalarResult();
    }

    //    /**
    //     * @return CommentVote[] Returns an array of CommentVote objects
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

    //    public function findOneBySomeField($value): ?CommentVote
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
