<?php

namespace App\Repository;

use App\Entity\GarageProgress;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GarageProgress>
 */
class GarageProgressRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GarageProgress::class);
    }


    ### BEGIN::UPDATE
    public function getLastStar(int $id): array
    {
        return $this->createQueryBuilder('p')
            ->select("
                CASE
                    WHEN p.isFullStar6 = 1 THEN 6
                    WHEN p.isFullStar5 = 1 THEN 5
                    WHEN p.isFullStar4 = 1 THEN 4
                    WHEN p.isFullStar3 = 1 THEN 3
                    WHEN p.isFullStar2 = 1 THEN 2
                    WHEN p.isFullStar1 = 1 THEN 1
                    ELSE 0
                END AS last_star
            ")
            ->addSelect('IDENTITY(p.garage) AS garage_id')
            ->where('p.garage = :garage_id')
            ->setParameter('garage_id', $id)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    ### ::END::UPDATE

    ### EVENTS

    /**
     * @param GarageProgress $entity
     * @param bool $flush
     * @return void
     */
    public function save(GarageProgress $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @param GarageProgress $entity
     * @param bool $flush
     * @return void
     */
    public function remove(GarageProgress $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return GarageProgress[] Returns an array of GarageProgress objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('g.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?GarageProgress
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
