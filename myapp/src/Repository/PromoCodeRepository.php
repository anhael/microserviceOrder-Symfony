<?php

namespace App\Repository;

use App\Entity\PromoCode;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;


/**
 * @extends ServiceEntityRepository<PromoCode>
 *
 * @method PromoCode|null find($id, $lockMode = null, $lockVersion = null)
 * @method PromoCode|null findOneBy(array $criteria, array $orderBy = null)
 * @method PromoCode[]    findAll()
 * @method PromoCode[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PromoCodeRepository extends ServiceEntityRepository
{

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PromoCode::class);
    }

    public function save(PromoCode $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(PromoCode $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function getPromocodesByPage($page, $itemsPerPage)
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

    public function findPromocode($promoName = null, $dateEvent = null)
    {
        $queryBuilder = $this->createQueryBuilder('p');

        if ($promoName) {
            $queryBuilder
                ->where('p.name LIKE :promoName')
                ->setParameter('promoName', $promoName . '%');
        }

        if ($dateEvent) {
            $startOfDay = new \DateTime($dateEvent);
            $startOfDay->setTime(0, 0, 0);

            $endOfDay = new \DateTime($dateEvent);
            $endOfDay->setTime(23, 59, 59);

            $queryBuilder
                ->andWhere('p.createDate BETWEEN :startDate AND :endDate')
                ->setParameter('startDate', $startOfDay)
                ->setParameter('endDate', $endOfDay);
        }

        $query = $queryBuilder->getQuery();
        return $query->getResult();
    }


    //    /**
    //     * @return PromoCode[] Returns an array of PromoCode objects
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

    //    public function findOneBySomeField($value): ?PromoCode
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
