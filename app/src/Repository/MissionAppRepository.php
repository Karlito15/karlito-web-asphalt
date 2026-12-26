<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\MissionApp;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MissionApp>
 */
class MissionAppRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MissionApp::class);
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
                'q.week AS Week',
                'q.class AS Class',
                'q.region AS Region',
                'q.track AS Track',
                'q.brand AS Brand',
                'q.description AS Description',
                'q.success AS Success',
                'q.target AS Target',
                'q.points AS Points',
                'q.isFinished AS Finished',
//                'task.name AS Task',
//                'type.name AS Type',
            ])
            ->where('q.deletedAt IS NULL')
            ->leftJoin('q.settingTask', 'task')
            ->addselect('task.name AS Task')
            ->leftJoin('q.settingType', 'type')
            ->addselect('type.name AS Type')
            ->orderBy('q.week', 'ASC')
        ;

        return $qb->getQuery()->getArrayResult();
    }

    ### EVENTS

    /**
     * @param MissionApp $entity
     * @param bool $flush
     * @return void
     */
    public function save(MissionApp $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @param MissionApp $entity
     * @param bool $flush
     * @return void
     */
    public function remove(MissionApp $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return MissionApp[] Returns an array of MissionApp objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('m.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?MissionApp
//    {
//        return $this->createQueryBuilder('m')
//            ->andWhere('m.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
