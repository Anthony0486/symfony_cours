<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    //    /**
//     * @return Book[] Returns an array of Book objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('b.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

    //    public function findOneBySomeField($value): ?Book
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
    public function findPublishedAfter(\DateTimeInterface $date): array
    {
        return $this->createQueryBuilder('b')
            ->select(
                'b.title, b.author, b.publishAt'
            )
            ->andWhere('b.publishAt >= :publishAt')
            ->setParameter('publishAt', $date)
            ->orderBy('b.publishAt', 'DESC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    public function findByCategory(string $categoryName): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.categories', 'c')
            ->andWhere('c.name = :name')
            ->setParameter('name', $categoryName)
            ->orderBy('b.id')
            ->getQuery()
            ->getResult()
        ;
    }
    public function findByTitle(string $title): ?book
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.title = :title')
            ->setParameter('title', $title)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
        public function findByCategories(array $categories): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.categories', 'cats')
            ->where('cats.name IN (:categories)')
            ->setParameter('categories', $categories)
            ->orderBy('b.id')
            ->getQuery()
            ->getResult();
    }
        public function countBooks(): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }
    public function countReservedBooks(): int
{
    return (int) $this->createQueryBuilder('b')
        ->select('COUNT(DISTINCT b.id)')
        ->innerJoin('b.users', 'u')
        ->getQuery()
        ->getSingleScalarResult();
}
    public function countReservations(): int
{
    return (int) $this->createQueryBuilder('b')
        ->select('COUNT(b.id)')
        ->innerJoin('b.users', 'u')
        ->getQuery()
        ->getSingleScalarResult();
}
    public function countUnreservedBooks(): int
{
    return (int) $this->createQueryBuilder('b')
        ->select('COUNT(b.id)')
        ->leftJoin('b.users', 'u')
        ->andWhere('u.id IS NULL')
        ->getQuery()
        ->getSingleScalarResult();
}
public function countBooksByCategory(): array
{
    return $this->createQueryBuilder('b')
        ->select('c.name AS category')
        ->addSelect('COUNT(b.id) AS total')
        ->innerJoin('b.categories', 'c')
        ->groupBy('c.id, c.name')
        ->orderBy('total', 'DESC')
        ->addOrderBy('c.name', 'ASC')
        ->getQuery()
        ->getScalarResult();
}
public function findTopReservedBooks(): array
{
    return $this->createQueryBuilder('b')
        ->select('b.title AS title')
        ->addSelect('COUNT(u.id) AS total')
        ->innerJoin('b.users', 'u')
        ->groupBy('b.id, b.title')
        ->orderBy('total', 'DESC')
        ->addOrderBy('b.title', 'ASC')
        ->setMaxResults(5)
        ->getQuery()
        ->getScalarResult();
}
}
