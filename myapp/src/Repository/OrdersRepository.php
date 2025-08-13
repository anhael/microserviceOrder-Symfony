<?php

namespace App\Repository;

use App\Entity\Orders;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Tools\Pagination\Paginator;

/**
 * @extends ServiceEntityRepository<Orders>
 *
 * @method Orders|null find($id, $lockMode = null, $lockVersion = null)
 * @method Orders|null findOneBy(array $criteria, array $orderBy = null)
 * @method Orders[]    findAll()
 * @method Orders[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class OrdersRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Orders::class);
    }

    public function save(Orders $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Orders $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function getOrdersByPage($page, $itemsPerPage)
    {
        $query = $this->createQueryBuilder('a')
            ->orderBy('a.id', 'DESC')
            ->getQuery();
        $paginator = new Paginator($query);
        $paginator->getQuery()
            ->setFirstResult($itemsPerPage * ($page - 1))
            ->setMaxResults($itemsPerPage);
        return $paginator;
    }

    public function getOrdersConfirmed($id, $state)
    {
        $query = $this->createQueryBuilder('e')
            ->andWhere("e.createUid =" . $id)
            ->andWhere("e.state ='" . $state . "'");
        $query = $query->getQuery();
        return $query->getResult();
    }

    public function findOrderByFields($id = null, $page = null, $fieldNames = null, $fieldValues = null, $dateFrom = null, $dateTo = null)
    {
        $limit = 5;
        $offset = 0;

        $queryBuilder = $this->createQueryBuilder('e');

        if ($id !== null) {
            $queryBuilder->andWhere('e.id = :id')->setParameter('id', $id);
        }

        if (($fieldNames && $fieldValues) && count($fieldNames) === count($fieldValues)) {
            $fieldCount = count($fieldNames);
            for ($i = 0; $i < $fieldCount; $i++) {
                $fieldName = $fieldNames[$i];
                $fieldValue = $fieldValues[$i];

                if (!empty($fieldName) &&  !empty($fieldValue)) {
                    if (is_numeric($fieldValue)) {
                        $queryBuilder
                            ->andWhere("e.$fieldName = :value$i")
                            ->setParameter("value$i", $fieldValue);
                    } else {
                        $queryBuilder
                            ->andWhere("e.$fieldName LIKE :value$i")
                            ->setParameter("value$i", $fieldValue . '%');
                    }
                }
            }
        }

        if ($page !== null && $page > 0) {
            $offset = ($page - 1) * $limit;
        }

        if ($dateFrom !== null && $dateTo !== null) {
            $queryBuilder
                ->andWhere('e.dateOrder BETWEEN :dateFrom AND :dateTo')
                ->setParameter('dateFrom', $dateFrom)
                ->setParameter('dateTo', $dateTo);
        }


        $queryBuilder
            ->orderBy('e.id', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit);

        $query = $queryBuilder->getQuery();
        return $query->getResult();
    }

    //    /**
    //     * @return Orders[] Returns an array of Orders objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('o')
    //            ->andWhere('o.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('o.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Orders
    //    {
    //        return $this->createQueryBuilder('o')
    //            ->andWhere('o.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
