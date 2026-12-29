<?php

namespace App\Repository;

use App\Entity\PatternCost;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PatternCost>
 */
class PatternCostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PatternCost::class);
    }

    ### EXPORTS

    /**
     * Retourne les informations pour les extraire dans un fichier CSV
     *
     * @return array
     */
    public function export(): array
    {
        $qb = $this->createQueryBuilder('q')
            ->select([
                'q.slug AS SlugCost',
                'q.level01 AS Level01',
                'q.level02 AS Level02',
                'q.level03 AS Level03',
                'q.level04 AS Level04',
                'q.level05 AS Level05',
                'q.level06 AS Level06',
                'q.level07 AS Level07',
                'q.level08 AS Level08',
                'q.level09 AS Level09',
                'q.level10 AS Level10',
                'q.level11 AS Level11',
                'q.level12 AS Level12',
                'q.level13 AS Level13',
                'q.common AS Common',
                'q.rare AS Rare',
                'q.epic AS Epic',
            ])
            ->where('q.deletedAt IS NULL')
            ->orderBy('q.id', 'ASC')
        ;

        return $qb->getQuery()->getArrayResult();
    }

    ### EVENTS

    /**
     * @param PatternCost $entity
     * @param bool $flush
     * @return void
     */
    public function save(PatternCost $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @param PatternCost $entity
     * @param bool $flush
     * @return void
     */
    public function remove(PatternCost $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return PatternCost[] Returns an array of PatternCost objects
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

//    public function findOneBySomeField($value): ?PatternCost
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
