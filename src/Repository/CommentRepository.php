<?php

namespace App\Repository;

use App\Entity\Article;
use App\Entity\Comment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Comment>
 */
class CommentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }

    /**
     * @return list<Comment>
     */
    public function findApprovedForArticle(Article $article): array
    {
        return $this->createQueryBuilder('comment')
            ->leftJoin('comment.author', 'author')->addSelect('author')
            ->andWhere('comment.article = :article')
            ->andWhere('comment.status = :status')
            ->setParameter('article', $article)
            ->setParameter('status', Comment::STATUS_APPROVED)
            ->orderBy('comment.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function countPending(): int
    {
        return (int) $this->createQueryBuilder('comment')
            ->select('COUNT(comment.id)')
            ->andWhere('comment.status = :status')
            ->setParameter('status', Comment::STATUS_PENDING)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
