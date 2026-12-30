<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\GarageApp;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GarageApp>
 */
class GarageAppRepository extends ServiceEntityRepository
{
    private const array SELECT_FIELDS = [
        'g.id',
        'g.stars',
        'g.gameUpdate',
        'g.orderCar',
        'g.orderStat',
        'g.level',
        'g.epic',
        'g.evo',
        'g.model',
        'g.class',
        'g.slug',
        'g.updatedAt',
    ];

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GarageApp::class);
    }

    ### BEGIN::INDEX
    /**
     * Retourne les voitures du garage
     *
     * @return array<string, mixed>
     */
    public function findList(): array
    {
        $qb = $this->queryGarage();

        ### ORDER
        $qb->orderBy('g.gameUpdate', 'DESC');
        $qb->addOrderBy('g.class', 'DESC');

        return $qb->getQuery()->getArrayResult();
    }
    ### ::END::INDEX

    ### BEGIN::CREATE
    /**
     * Retourne la valeur de la dernière mise à jour
     *
     * @return int
     */
    public function getLastUpdate(): int
    {
        $garage = $this->findOneBy([], ['gameUpdate' => 'DESC']);
        if ($garage) {
            return $garage->getGameUpdate();
        }

        return 0;
    }
    ### ::END::CREATE

    ### BEGIN::PAGES
    /**
     * Pour les pages Pages/Filter & Pages/Settings
     *
     * @param array|null $where
     * @return GarageApp[]
     */
    public function getGaragePageFilter(array|null $where = null): array
    {
        $qb = $this->queryGarageFull();

        ### WHERE
        if (!is_null($where)) {
            foreach ($where as $key => $value) {
                $parameter = str_replace('.', '_', $key);
                $qb->andWhere($key . ' = :' . $parameter)->setParameter($parameter, $value);
            }
        }

        ### ORDER
        $qb->addOrderBy('g.orderCar', 'ASC');

        return $qb->getQuery()->getArrayResult();
    }

    /**
     * @param array|null $where     column and value
     * @param array|null $order     column and sense ('ASC' or 'DESC')
     * @param array|null $limit     offset and limit
     * @return array
     */
    public function getGaragePageOrder(array|null $where = null, array|null $order = null, array|null $limit = null): array
    {
        $qb = $this->queryGarage();

        ### WHERE
        if ($where) {
            $key = key($where);
            $qb->andWhere($key . ' = :value')->setParameter('value', $where[$key]);
        }

        ### ORDER
        if ($order) {
            $key = key($order);
            $qb->addOrderBy($key, $order[$key]);
        }

        ### LIMIT
        if ($limit) {
            $qb->setFirstResult($limit[0])->setMaxResults($limit[1]);
        }


        return $qb->getQuery()->getArrayResult();
    }
    ### ::END::PAGES

    ### BEGIN::EXPORTS
    /**
     * Retourne les informations pour les extraire dans un fichier CSV
     *
     * @return array
     */
    public function export(): array
    {
        $qb = $this
            ->createQueryBuilder('g')
            ->select([
                'b.name AS Brand',
                'g.model AS Model',
                'g.stars AS Stars',
                'g.gameUpdate AS GameUpdate',
                'g.orderCar AS OrderCar',
                'g.orderStat AS OrderStat',
                'g.level AS Level',
                'g.epic AS Epic',
                'g.evo AS Evo',
                'g.class AS Class',
                'pattern_blueprint.slug AS PatternBlueprintSlug',
                'pattern_cost.slug AS PatternCostSlug',
                'pattern_upgrade.slug AS PatternUpgradeSlug',
                'g.uuid AS UUID',
            ])
            ->join('g.settingBrand', 'b')
            ->join('g.patternBlueprint', 'pattern_blueprint')
            ->join('g.patternCost', 'pattern_cost')
            ->join('g.patternUpgrade', 'pattern_upgrade')
            ->orderBy('g.gameUpdate', 'ASC')
            ->addOrderBy('g.gameUpdate', 'ASC')
            ->addOrderBy('b.name', 'ASC')
        ;

        return $qb->getQuery()->getArrayResult();
    }
    ### ::END::EXPORTS

    ### BEGIN::STATISTICAL
    /**
     * @param string $criteria
     * @return int
     */
    public function countByClass(string $criteria): int
    {
        $validClass = ['D', 'C', 'B', 'A', 'S'];
        ### Query Builder
        $qb = $this->createQueryBuilder('g');
        $qb
            ### Select
            ->select('COUNT(g.id) AS Total')
            ### Order By
            ->orderBy('g.gameUpdate', 'ASC')
            ### Join
            ->join('g.status', 'status')
            ->where('status.isArchived = :archived')->setParameter('archived', false)
        ;
        ### Where
        if (in_array($criteria, $validClass)) {
            $qb
                ->andWhere('g.class = :class')->setParameter('class', $criteria)
            ;
            ### Result
            $result = $qb->getQuery()->getSingleColumnResult();
        } else {
            ### Result
            $result = $qb->getQuery()->getSingleColumnResult();
        }

        return $result[0];
    }

    /**
     * @return array
     */
    public function countStatusByClass(): array
    {
        $qb = $this->createQueryBuilder('g');
        $qb
            ->select(
            'SUM(CASE WHEN status.isNeedKey = true THEN 1 ELSE 0 END) AS NeedKey',
            'SUM(CASE WHEN status.isUnblock = false THEN 1 ELSE 0 END) AS Block',
            'SUM(CASE WHEN status.isUnblock = true THEN 1 ELSE 0 END) AS Unblock',
            'SUM(CASE WHEN status.isGold = true THEN 1 ELSE 0 END) AS Gold',
            'SUM(CASE WHEN status.isToUpgrade = true THEN 1 ELSE 0 END) AS ToUpgrade',
            'SUM(CASE WHEN status.isEvo = true THEN 1 ELSE 0 END) AS Evo',
            'COUNT(g.id) AS Total'
            )
            ->groupBy('g.class')
            ### Join
            ->join('g.status', 'status')
            ->where('status.isArchived = :archived')->setParameter('archived', false)
        ;

        return $qb->getQuery()->getResult();
    }

    /**
     * Compte le nombre de voitures par marque
     *
     * @param string $criteria
     * @return int
     */
    public function countByBrand(string $criteria): int
    {
        $query = $this->createQueryBuilder('g')
            ->select('COUNT(g.model)')
            ### Join Setting Brand
            ->leftJoin('g.settingBrand', 'settingBrand')
            ->addSelect('settingBrand.name AS brand')
            ### WHERE
            ->where('settingBrand.name = :criteria')
            ->setParameter('criteria', $criteria)
            ### GROUP BY
            ->groupBy('g.model')
        ;
        $result = $query->getQuery()->getResult();

        return count($result);
    }
    ### ::END::STATISTICAL

    ### BEGIN::EVENTS
    /**
     * @param GarageApp $entity
     * @param bool $flush
     * @return void
     */
    public function save(GarageApp $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @param GarageApp $entity
     * @param bool $flush
     * @return void
     */
    public function remove(GarageApp $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
    ### ::END::EVENTS

    /** PRIVATE METHODS */

    /**
     * Retourne toutes les colonnes du Garage avec les liaisons
     *
     * @return QueryBuilder
     */
    private function queryGarage(): QueryBuilder
    {
        return $this->createQueryBuilder('g')
            ->select(self::SELECT_FIELDS)
            ### Join Garage Status
            ->leftJoin('g.status', 'status')
            ->addSelect('status.isNeedKey AS status_key')
            ->addSelect('status.isUnblock AS status_unblock')
            ->addSelect('status.isGold AS status_gold')
            ->addSelect('status.isToUpgrade AS status_to_upgrade')
            ->addSelect('status.isEventClass AS status_event_class')
            ->addSelect('status.isArchived AS status_archived')
            ### Join Setting Brand
            ->leftJoin('g.settingBrand', 'settingBrand')
            ->addSelect('settingBrand.name AS brand')
            ### GROUP BY
            ->groupBy('g.id');
    }

    /**
     * Retourne toutes les colonnes du Garage avec les liaisons
     *
     * @return QueryBuilder
     */
    private function queryGarageFull(): QueryBuilder
    {
        return $this->createQueryBuilder('g')
            ->select(self::SELECT_FIELDS)
            ### Join Garage Blueprint
            ->leftJoin('g.blueprint', 'blueprint')
            ->addSelect('blueprint.star1 AS garage_star1')
            ->addSelect('blueprint.star2 AS garage_star2')
            ->addSelect('blueprint.star3 AS garage_star3')
            ->addSelect('blueprint.star4 AS garage_star4')
            ->addSelect('blueprint.star5 AS garage_star5')
            ->addSelect('blueprint.star6 AS garage_star6')
            ->addSelect('blueprint.total AS garage_total')
            ### Join Garage Gauntlet
//            ->leftJoin('g.gauntlet', 'gauntlet')
//            ->addSelect('gauntlet.division AS gauntlet_division')
            ### Join Garage Progress
            ->leftJoin('g.progress', 'progress')
            ->addSelect('progress.isToInstallUpgrade AS progress_is_to_install_upgrade')
            ->addSelect('progress.isToInstallImport AS progress_is_to_install_import')
            ->addSelect('progress.isFullBlueprint AS progress_is_full_blueprint')
            ->addSelect('progress.isFullUpgrade AS progress_is_full_upgrade')
            ->addSelect('progress.isFullImport AS progress_is_full_import')
            ->addSelect('progress.isToGold AS progress_is_to_gold')
            ->addSelect('progress.isFullEvo AS progress_is_full_evo')
            ### Join Garage Rank
            ->leftJoin('g.rank', 'rank')
            ->addSelect('rank.star0 AS rank_star0')
            ->addSelect('rank.star1 AS rank_star1')
            ->addSelect('rank.star2 AS rank_star2')
            ->addSelect('rank.star3 AS rank_star3')
            ->addSelect('rank.star4 AS rank_star4')
            ->addSelect('rank.star5 AS rank_star5')
            ->addSelect('rank.star6 AS rank_star6')
            ### Join Garage Stat Actual
            ->leftJoin('g.statCurrent', 'statCurrent')
            ->addSelect('statCurrent.speed AS current_speed')
            ->addSelect('statCurrent.acceleration AS current_acceleration')
            ->addSelect('statCurrent.handling AS current_handling')
            ->addSelect('statCurrent.nitro AS current_nitro')
            ->addSelect('statCurrent.average AS current_average')
            ### Join Garage Stat Max
            ->leftJoin('g.statMax', 'statMax')
            ->addSelect('statMax.speed AS max_speed')
            ->addSelect('statMax.acceleration AS max_acceleration')
            ->addSelect('statMax.handling AS max_handling')
            ->addSelect('statMax.nitro AS max_nitro')
            ->addSelect('statMax.average AS max_average')
            ### Join Garage Stat Min
            ->leftJoin('g.statMin', 'statMin')
            ->addSelect('statMin.speed AS min_speed')
            ->addSelect('statMin.acceleration AS min_acceleration')
            ->addSelect('statMin.handling AS min_handling')
            ->addSelect('statMin.nitro AS min_nitro')
            ->addSelect('statMin.average AS min_average')
            ### Join Garage Status
            ->leftJoin('g.status', 'status')
            ->addSelect('status.isNeedKey AS status_key')
            ->addSelect('status.isUnblock AS status_unblock')
            ->addSelect('status.isGold AS status_gold')
            ->addSelect('status.isToUpgrade AS status_to_upgrade')
            ->addSelect('status.isEventClass AS status_event_class')
            ->addSelect('status.isArchived AS status_archived')
            ### Join Garage Upgrade
            ->leftJoin('g.upgrade', 'upgrade')
            ->addSelect('upgrade.speed AS upgrade_speed')
            ->addSelect('upgrade.acceleration AS upgrade_acceleration')
            ->addSelect('upgrade.handling AS upgrade_handling')
            ->addSelect('upgrade.nitro AS upgrade_nitro')
            ->addSelect('upgrade.common AS upgrade_common')
            ->addSelect('upgrade.rare AS upgrade_rare')
            ->addSelect('upgrade.epic AS upgrade_epic')
            ### Join Pattern Blueprint
            ->leftJoin('g.patternBlueprint', 'PatternBlueprint')
            ->addSelect('PatternBlueprint.star1 AS pattern_star1')
            ->addSelect('PatternBlueprint.star2 AS pattern_star2')
            ->addSelect('PatternBlueprint.star3 AS pattern_star3')
            ->addSelect('PatternBlueprint.star4 AS pattern_star4')
            ->addSelect('PatternBlueprint.star5 AS pattern_star5')
            ->addSelect('PatternBlueprint.star6 AS pattern_star6')
            ->addSelect('PatternBlueprint.total AS pattern_total')
            ### Join Pattern Cost
//            ->leftJoin('g.settingUnitPrice', 'settingUnitPrice')
//            ->addSelect('settingUnitPrice.level01 AS unitPrice_level01')
//            ->addSelect('settingUnitPrice.level02 AS unitPrice_level02')
//            ->addSelect('settingUnitPrice.level03 AS unitPrice_level03')
//            ->addSelect('settingUnitPrice.level04 AS unitPrice_level04')
//            ->addSelect('settingUnitPrice.level05 AS unitPrice_level05')
//            ->addSelect('settingUnitPrice.level06 AS unitPrice_level06')
//            ->addSelect('settingUnitPrice.level07 AS unitPrice_level07')
//            ->addSelect('settingUnitPrice.level08 AS unitPrice_level08')
//            ->addSelect('settingUnitPrice.level09 AS unitPrice_level09')
//            ->addSelect('settingUnitPrice.level10 AS unitPrice_level10')
//            ->addSelect('settingUnitPrice.level11 AS unitPrice_level11')
//            ->addSelect('settingUnitPrice.level12 AS unitPrice_level12')
//            ->addSelect('settingUnitPrice.level13 AS unitPrice_level13')
//            ->addSelect('settingUnitPrice.common AS unitPrice_common')
//            ->addSelect('settingUnitPrice.rare AS unitPrice_rare')
//            ->addSelect('settingUnitPrice.epic AS unitPrice_epic')
            ### Join Pattern Upgrade
//            ->leftJoin('g.patternBlueprint', 'PatternBlueprint')
            ### Join Setting Brand
            ->leftJoin('g.settingBrand', 'settingBrand')
            ->addSelect('settingBrand.name AS brand')
            ### GROUP BY
            ->groupBy('g.id');
    }

//    /**
//     * @return GarageApp[] Returns an array of GarageApp objects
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

//    public function findOneBySomeField($value): ?GarageApp
//    {
//        return $this->createQueryBuilder('g')
//            ->andWhere('g.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
