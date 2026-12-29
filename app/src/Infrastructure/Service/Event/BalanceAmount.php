<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Event;

use App\Event\GarageAppEvent;

final readonly class BalanceAmount
{
    public static function updateAmount(GarageAppEvent $event): void
    {
        ### variables
        $garage  = $event->initGarageEntity();
        $entity  = $garage->getAmount();
//        $common  = $garage->getPatternUpgrade()->getCommon();
//        $rare    = $garage->getPatternUpgrade()->getRare();
//        $epic    = $garage->getPatternUpgrade()->getEpic();

        ### set datas
//        $entity
//            ->setLevel01(4 * $event->getSettingUnitPriceLevel01())
//            ->setLevel02(4 * $event->getSettingUnitPriceLevel02())
//            ->setLevel03(4 * $event->getSettingUnitPriceLevel03())
//            ->setLevel04(4 * $event->getSettingUnitPriceLevel04())
//            ->setLevel05(4 * $event->getSettingUnitPriceLevel05())
//            ->setLevel06(4 * $event->getSettingUnitPriceLevel06())
//            ->setLevel07(4 * $event->getSettingUnitPriceLevel07())
//            ->setLevel08(4 * $event->getSettingUnitPriceLevel08())
//            ->setLevel09(4 * $event->getSettingUnitPriceLevel09())
//            ->setLevel10(4 * $event->getSettingUnitPriceLevel10())
//            ->setLevel11(4 * $event->getSettingUnitPriceLevel11())
//            ->setLevel12(4 * $event->getSettingUnitPriceLevel12())
//            ->setLevel13(4 * $event->getSettingUnitPriceLevel13())
//            ->setCommon($common * $event->getSettingUnitPriceCommon())
//            ->setRare($rare * $event->getSettingUnitPriceRare())
//            ->setEpic($epic * $event->getSettingUnitPriceEpic())
//        ;
    }
}
