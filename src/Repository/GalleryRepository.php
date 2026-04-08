<?php

namespace App\Repository;

use App\Entity\Gallery;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Gallery>
 */
class GalleryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Gallery::class);
    }

    /**
     * @return list<Gallery>
     */
    public function findLatest(int $limit = 4): array
    {
        return $this->createQueryBuilder('gallery')
            ->leftJoin('gallery.images', 'images')->addSelect('images')
            ->orderBy('gallery.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return list<Gallery>
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('gallery')
            ->leftJoin('gallery.images', 'images')->addSelect('images')
            ->orderBy('gallery.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findOneWithImagesBySlug(string $slug): ?Gallery
    {
        return $this->createQueryBuilder('gallery')
            ->leftJoin('gallery.images', 'images')->addSelect('images')
            ->andWhere('gallery.slug = :slug')
            ->setParameter('slug', $slug)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
