<?php declare(strict_types=1);

namespace App\Repository;

use App\DTO\PostStar as PostStarDTO;
use App\Entity\PostStar;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * @extends ServiceEntityRepository<PostStar>
 */
class PostStarRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PostStar::class);
    }

    public function save(PostStar $star): void
    {
        $this->getEntityManager()->persist($star);
        $this->getEntityManager()->flush();
    }

    public function getOneBy(Uuid $userId, Uuid $postId): ?PostStar
    {
        return $this->createQueryBuilder('s')
            ->select('s')
            ->where('s.post = :postId')
            ->andWhere('s.author = :userId')
            ->setParameter('postId', $postId, UuidType::NAME)
            ->setParameter('userId', $userId, UuidType::NAME)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function countForPost(Uuid $postId): PostStarDTO
    {
        $result = $this->createQueryBuilder('s')
            ->select('COUNT(s.id) as total, AVG(s.star) as mean')
            ->where('s.post = :postId')
            ->setParameter('postId', $postId, UuidType::NAME)
            ->getQuery()
            ->getSingleResult();

        if (!isset($result['total'])) {
            return new PostStarDTO(0, 0);
        }

        return new PostStarDTO(
            (int) $result['total'],
            round((float) $result['mean'], 2),
        );
    }

    public function meanForBlog(Uuid $blogId): ?float
    {
        return $this->createQueryBuilder('s')
            ->select('AVG(s.star)')
            ->leftJoin('s.post', 'p')
            ->where('p.blog = :blogId')
            ->setParameter('blogId', $blogId, UuidType::NAME)
            ->getQuery()
            ->getSingleScalarResult();

    }

    //    /**
    //     * @return PostStar[] Returns an array of PostStar objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?PostStar
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
