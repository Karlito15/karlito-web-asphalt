<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Event;

use App\Entity\GarageApp;
use App\Entity\GarageProgress;
use App\Event\GarageAppEvent;

final readonly class Level
{
    public static function updateLevel(GarageAppEvent $event): void
    {
        ### Variables
        $garage     = $event->initGarageEntity();
        $progress   = $event->initGarageEntity()->getProgress();
        $stars      = $garage->getStars();

        ### Conditions
        switch ($stars) :
            case 3:
                ### Level 08
                if (self::star2($progress) && !self::star3($progress) && !self::star4($progress) && !self::star5($progress) && !self::star6($progress)) {
                    $garage->setLevel(8);
                }
                ### Level 10
                if (self::star2($progress) && self::star3($progress) && !self::star4($progress) && !self::star5($progress) && !self::star6($progress)) {
                    $garage->setLevel(10);
                }
                break;
            case 4:
                ### Level 07
                if (self::star2($progress) && !self::star3($progress) && !self::star4($progress) && !self::star5($progress) && !self::star6($progress)) {
                    $garage->setLevel(7);
                }
                ### Level 09
                if (self::star2($progress) && self::star3($progress) && !self::star4($progress) && !self::star5($progress) && !self::star6($progress)) {
                    $garage->setLevel(9);
                }
                ### Level 11
                if (self::star2($progress) && self::star3($progress) && self::star4($progress) && !self::star5($progress) && !self::star6($progress)) {
                    $garage->setLevel(11);
                }
                break;
            case 5:
                ### Level 06
                self::extracted($progress, $garage);
                break;
            case 6:
                ### Level 06
                self::extracted($progress, $garage);
                ### Level 13
                if (self::star2($progress) && self::star3($progress) && self::star4($progress) && self::star5($progress) && self::star6($progress)) {
                    $garage->setLevel(13);
                }
                break;
        endswitch;
    }

    /**
     * @param GarageApp $garage
     * @param GarageProgress $progress
     * @return void
     */
    protected static function extracted(GarageProgress $progress, GarageApp $garage): void
    {
        if (self::star2($progress) && !self::star3($progress) && !self::star4($progress) && !self::star5($progress) && !self::star6($progress)) {
            $garage->setLevel(6);
        }
        ### Level 08
        if (self::star2($progress) && self::star3($progress) && !self::star4($progress) && !self::star5($progress) && !self::star6($progress)) {
            $garage->setLevel(8);
        }
        ### Level 10
        if (self::star2($progress) && self::star3($progress) && self::star4($progress) && !self::star5($progress) && !self::star6($progress)) {
            $garage->setLevel(10);
        }
        ### Level 12
        if (self::star2($progress) && self::star3($progress) && self::star4($progress) && self::star5($progress) && !self::star6($progress)) {
            $garage->setLevel(12);
        }
    }

    /** PRIVATE METHODS */

    private static function star2(GarageProgress $progress): bool
    {
        return (bool) $progress->isFullStar2();
    }

    private static function star3(GarageProgress $progress): bool
    {
        return (bool) $progress->isFullStar3();
    }

    private static function star4(GarageProgress $progress): bool
    {
        return (bool) $progress->isFullStar4();
    }

    private static function star5(GarageProgress $progress): bool
    {
        return (bool) $progress->isFullStar5();
    }

    private static function star6(GarageProgress $progress): bool
    {
        return (bool) $progress->isFullStar6();
    }
}
