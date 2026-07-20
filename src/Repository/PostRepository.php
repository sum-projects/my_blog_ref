<?php

namespace App\Repository;

use App\Entity\Post;
use App\Enum\PostStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * @extends ServiceEntityRepository<Post>
 */
class PostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Post::class);
    }

    public function save(Post $post): void
    {
        $this->getEntityManager()->persist($post);
        $this->getEntityManager()->flush();
    }

    public function remove(Post $post): void
    {
        $this->getEntityManager()->remove($post);
        $this->getEntityManager()->flush();
    }

    public function countAll(): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return array<Post>
     */
    public function getListByBlog(Uuid $blogId, int $offset, int $limit): array
    {
        return $this->createQueryBuilder('p')
            ->select('p')
            ->where('p.blog = :blogId')
            ->andWhere('p.status = :status')
            ->setParameter('blogId', $blogId, UuidType::NAME)
            ->setParameter('status', PostStatus::Published)
            ->orderBy('p.createdAt', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function getOneById(Uuid $id, PostStatus $status = PostStatus::Published): ?Post
    {
        return $this->createQueryBuilder('p')
            ->select('p')
            ->where('p.id = :id')
            ->setParameter('id', $id, UuidType::NAME)
            ->andWhere('p.status = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getByCategory(Uuid $categoryId): array
    {
        return $this->createQueryBuilder('p')
            ->select('p')
            ->where('p.category = :categoryId')
            ->setParameter('categoryId', $categoryId, UuidType::NAME)
            ->getQuery()
            ->getResult();
    }

    public function countForBlog(Uuid $blogId): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.blog = :blogId')
            ->setParameter('blogId', $blogId, UuidType::NAME)
            ->getQuery()
            ->getSingleScalarResult();
    }

//    public function getListByBlog(Uuid $blogId): array
//    {
//        return $this->createQueryBuilder('p')
//            ->select('p')
//            ->where('p.blog = :blogId')
//            ->setParameter('blogId', $blogId, UuidType::NAME)
//            ->getQuery()
//            ->getResult();
//    }

//    /**
//     * @return Post[] Returns an array of Post objects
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

//    public function findOneBySomeField($value): ?Post
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
