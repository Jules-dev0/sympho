<?php

namespace App\Repository;

use App\Entity\Page;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Page>
 */
class PageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Page::class);
    }

    /**
     * @return list<Page>
     */
    public function findNavigationPages(): array
    {
        return $this->createQueryBuilder('page')
            ->leftJoin('page.children', 'children')
            ->addSelect('children')
            ->andWhere('page.parent IS NULL')
            ->andWhere('page.moderationStatus = :status')
            ->setParameter('status', Page::STATUS_PUBLISHED)
            ->orderBy('page.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findPublishedBySlug(string $slug): ?Page
    {
        return $this->createQueryBuilder('page')
            ->leftJoin('page.category', 'category')->addSelect('category')
            ->leftJoin('page.gallery', 'gallery')->addSelect('gallery')
            ->leftJoin('page.parent', 'parent')->addSelect('parent')
            ->leftJoin('page.children', 'children')->addSelect('children')
            ->andWhere('page.slug = :slug')
            ->andWhere('page.moderationStatus = :status')
            ->setParameter('slug', $slug)
            ->setParameter('status', Page::STATUS_PUBLISHED)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function countPublished(): int
    {
        return (int) $this->createQueryBuilder('page')
            ->select('COUNT(page.id)')
            ->andWhere('page.moderationStatus = :status')
            ->setParameter('status', Page::STATUS_PUBLISHED)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
