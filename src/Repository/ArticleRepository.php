<?php

namespace App\Repository;

use App\Entity\Article;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Article>
 */
class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

    /**
     * @return list<Article>
     */
    public function findLatestPublished(int $limit = 6): array
    {
        return $this->createQueryBuilder('article')
            ->leftJoin('article.category', 'category')->addSelect('category')
            ->leftJoin('article.tags', 'tags')->addSelect('tags')
            ->leftJoin('article.author', 'author')->addSelect('author')
            ->andWhere('article.moderationStatus = :status')
            ->setParameter('status', Article::STATUS_PUBLISHED)
            ->orderBy('article.publishedAt', 'DESC')
            ->addOrderBy('article.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<Article>
     */
    public function findAllPublished(): array
    {
        return $this->findLatestPublished(100);
    }

    public function findPublishedBySlug(string $slug): ?Article
    {
        return $this->createQueryBuilder('article')
            ->leftJoin('article.category', 'category')->addSelect('category')
            ->leftJoin('article.tags', 'tags')->addSelect('tags')
            ->leftJoin('article.author', 'author')->addSelect('author')
            ->andWhere('article.slug = :slug')
            ->andWhere('article.moderationStatus = :status')
            ->setParameter('slug', $slug)
            ->setParameter('status', Article::STATUS_PUBLISHED)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function countPublished(): int
    {
        return (int) $this->createQueryBuilder('article')
            ->select('COUNT(article.id)')
            ->andWhere('article.moderationStatus = :status')
            ->setParameter('status', Article::STATUS_PUBLISHED)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
