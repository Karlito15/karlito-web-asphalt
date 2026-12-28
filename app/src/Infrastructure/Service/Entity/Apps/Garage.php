<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Apps;

use App\Entity\GarageApp;
use App\Entity\GarageBalanceAmount;
use App\Entity\GarageBalanceDue;
use App\Entity\GarageBalancePaid;
use App\Entity\GarageBlueprint;
use App\Entity\GarageGauntletRate;
use App\Entity\GarageProgress;
use App\Entity\GarageRank;
use App\Entity\GarageStatCurrent;
use App\Entity\GarageStatMax;
use App\Entity\GarageStatMin;
use App\Entity\GarageStatus;
use App\Entity\GarageUpgrade;
use App\Entity\PatternBlueprint;
use App\Entity\PatternCost;
use App\Entity\PatternUpgrade;
use App\Entity\SettingBrand;
use App\Enum\SettingClass;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;

final class Garage
{
    public static function createGarage(EntityManagerInterface $manager, array $datas): GarageApp
    {
        $entity = new GarageApp();
        self::setGarageApp($entity, $datas);
        ### Relations
        $brand      = $manager->getRepository(SettingBrand::class)->findOneBy(['name' => $datas['Brand']]);
        $bluepint   = $manager->getRepository(PatternBlueprint::class)->findOneBy(['slug' => $datas['PatternBlueprintSlug']]);
        $cost       = $manager->getRepository(PatternCost::class)->findOneBy(['slug' => $datas['PatternCostSlug']]);
        $upgrade    = $manager->getRepository(PatternUpgrade::class)->findOneBy(['slug' => $datas['PatternUpgradeSlug']]);
        $entity->setSettingBrand($brand);
        $entity->setPatternBlueprint($bluepint);
        $entity->setPatternCost($cost);
        $entity->setPatternUpgrade($upgrade);

        return $entity;
    }

    public static function updateGarage(GarageApp $entity, array $datas): GarageApp
    {
        return $entity;
    }

    /** RELATIONSHIP */

    public static function createBalanceAmount(EntityManagerInterface $entityManager, array $datas): GarageBalanceAmount
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageBalanceAmount();
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createBalanceDue(EntityManagerInterface $entityManager, array $datas): GarageBalanceDue
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageBalanceDue();
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createBalancePaid(EntityManagerInterface $entityManager, array $datas): GarageBalancePaid
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageBalancePaid();
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createBlueprint(EntityManagerInterface $entityManager, array $datas): GarageBlueprint
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageBlueprint();
        $entity->setStar1((int) self::NullToZero($datas['Star1']));
        $entity->setStar2((int) $datas['Star2']);
        $entity->setStar3((int) $datas['Star3']);
        if ($garage->getStars() === 4) {
            $entity->setStar4((int) $datas['Star4']);
        }

        if ($garage->getStars() === 5) {
            $entity->setStar4((int) $datas['Star4']);
            $entity->setStar5((int) $datas['Star5']);
        }

        if ($garage->getStars() === 6) {
            $entity->setStar4((int) $datas['Star4']);
            $entity->setStar5((int) $datas['Star5']);
            $entity->setStar6((int) $datas['Star6']);
        }
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createGauntlet(EntityManagerInterface $entityManager, array $datas): GarageGauntletRate
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageGauntletRate();
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createProgress(EntityManagerInterface $entityManager, array $datas): GarageProgress
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageProgress();
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createRank(EntityManagerInterface $entityManager, array $datas): GarageRank
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageRank();
        $entity
            ->setStar0((int) $datas['Rank0'])
            ->setStar1((int) $datas['Rank1'])
            ->setStar2((int) $datas['Rank2'])
            ->setStar3((int) $datas['Rank3'])
        ;
        if ($garage->getStars() === 4) {
            $entity->setStar4((int) $datas['Rank4']);
        }
        if ($garage->getStars() === 5) {
            $entity->setStar4((int) $datas['Rank4']);
            $entity->setStar5((int) $datas['Rank5']);
        }
        if ($garage->getStars() === 6) {
            $entity->setStar4((int) $datas['Rank4']);
            $entity->setStar5((int) $datas['Rank5']);
            $entity->setStar6((int) $datas['Rank6']);
        }
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createStatCurrent(EntityManagerInterface $entityManager, array $datas): GarageStatCurrent
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageStatCurrent();
        $entity
            ->setSpeed((float) str_replace(',', '.', $datas['Speed']))
            ->setAcceleration((float) str_replace(',', '.', $datas['Acceleration']))
            ->setHandling((float) str_replace(',', '.', $datas['Handling']))
            ->setNitro((float) str_replace(',', '.', $datas['Nitro']))
        ;
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createStatMax(EntityManagerInterface $entityManager, array $datas): GarageStatMax
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageStatMax();
        $entity
            ->setSpeed((float) str_replace(',', '.', $datas['Speed']))
            ->setAcceleration((float) str_replace(',', '.', $datas['Acceleration']))
            ->setHandling((float) str_replace(',', '.', $datas['Handling']))
            ->setNitro((float) str_replace(',', '.', $datas['Nitro']))
        ;
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createStatMin(EntityManagerInterface $entityManager, array $datas): GarageStatMin
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageStatMin();
        $entity
            ->setSpeed((float) str_replace(',', '.', $datas['Speed']))
            ->setAcceleration((float) str_replace(',', '.', $datas['Acceleration']))
            ->setHandling((float) str_replace(',', '.', $datas['Handling']))
            ->setNitro((float) str_replace(',', '.', $datas['Nitro']))
        ;
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createStatus(EntityManagerInterface $entityManager, array $datas): GarageStatus
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageStatus();
        $entity
            ->setIsNeedKey((bool) $datas['isNeedKey'])
            ->setIsUnblock((bool) $datas['isUnblock'])
            ->setIsGold(false)                        // To Calculate
            ->setIsToUpgrade((bool) $datas['isToUpgrade'])
            ->setIsEvo((bool) $datas['isEvo'])
            ->setIsEventClass((bool) $datas['isEventClass'])
            ->setIsArchived(false)
        ;
        $entity->setGarage($garage);

        return $entity;
    }

    public static function createUpgrade(EntityManagerInterface $entityManager, array $datas): GarageUpgrade
    {
        $garage = self::findGarage($entityManager, $datas);

        $entity = new GarageUpgrade();
        $entity
            ->setSpeed((int) $datas['UpgSpeed'])
            ->setAcceleration((int) $datas['UpgAcceleration'])
            ->setHandling((int) $datas['UpgHandling'])
            ->setNitro((int) $datas['UpgNitro'])
            ->setCommon((int) $datas['UpgCommon'])
            ->setRare((int) $datas['UpgRare'])
            ->setEpic((int) $datas['UpgEpic'])
        ;
        $entity->setGarage($garage);

        return $entity;
    }

    /** PRIVATE METHOD */

    /**
     * @param GarageApp $entity
     * @param array $datas
     * @return void
     */
    private static function setGarageApp(GarageApp $entity, array $datas): void
    {
        switch ($datas['Class']):
            case 'D':
                $class = SettingClass::D;
                break;
            case 'C':
                $class = SettingClass::C;
                break;
            case 'B':
                $class = SettingClass::B;
                break;
            case 'A':
                $class = SettingClass::A;
                break;
            case 'S':
                $class = SettingClass::S;
                break;
        endswitch;

        $entity->setModel($datas['Model']);
        $entity->setStars((int) $datas['Stars']);
        $entity->setGameUpdate((int) $datas['GameUpdate']);
        $entity->setOrderCar((int) $datas['OrderCar']);
        $entity->setOrderStat((int) $datas['OrderStat']);
        $entity->setLevel((int) $datas['Level']);
        $entity->setEpic((int) $datas['Epic']);
        $entity->setEvo((int) $datas['Evo']);
        $entity->setClass($class);
        $entity->setUuid($datas['UUID']);
    }

    /**
     * @param EntityManagerInterface $manager
     * @param array $datas
     * @return GarageApp
     */
    private static function findGarage(EntityManagerInterface $manager, array $datas): GarageApp
    {
        if (is_null($datas['Brand'])) {
            throw new RuntimeException('Brand cannot be null :: ' . $datas['Brand']);
        }

        if (is_null($datas['Model'])) {
            throw new RuntimeException('Model cannot be null :: ' . $datas['Model']);
        }

        // return $manager->getRepository(GarageApp::class)->findOneByBrandAndModel($datas['Brand'], $datas['Model']);
        $query = $manager->getRepository(GarageApp::class)->findOneBy(['uuid' => $datas['UUID']]);
        if (is_null($query)) {
            throw new RuntimeException('Garage cannot be null :: ' . $datas['Brand'] . ' ' . $datas['Model']);
        }
        return $manager->getRepository(GarageApp::class)->findOneBy(['uuid' => $datas['UUID']]);
    }

    /**
     * @param string|null $value
     * @return string
     */
    private static function NullToZero(?string $value = null): string
    {
        if ($value === 'NULL' OR $value === null) {
            return '0';
        }

        if ($value === 'Key') {
            return '1';
        }

        return $value;
    }
}
