<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Event;

use App\Event\GarageProgressEvent;

final readonly class Progress
{
    /** BLUEPRINTS */
    public static function toggleIsFullStar1(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $blueprint  = $event->getCurrent();
        $pattern    = $event->getTarget();
        $isKey      = $event->isNeedKey();

        ### Condition
        /** Pas de Clé nécessaire ; Uniquement Blueprint */
        if ($isKey === false) :
            if ($pattern === $blueprint) :
                $progress->setIsFullStar1(true);
            else :
                $progress->setIsFullStar1(false);
            endif;
        endif;
        /** Clé Obligatoire */
        if ($isKey === true) :
            if ($blueprint > $pattern) :
                $progress->setIsFullStar1(true);
            else :
                $progress->setIsFullStar1(false);
            endif;
        endif;
    }

    public static function toggleIsFullStar2(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $blueprint  = $event->initBlueprintEntity();
        $pattern    = $event->initPatternBlueprintEntity();

        ### Condition
        if ($blueprint->getStar2() > 0) :
            if ($pattern->getStar2() === $blueprint->getStar2()) :
                $progress->setIsFullStar2(true);
            else :
                $progress->setIsFullStar2(false);
            endif;
        else :
            ### Default
            $progress->setIsFullStar2(false);
        endif;
    }

    public static function toggleIsFullStar3(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $blueprint  = $event->initBlueprintEntity();
        $pattern    = $event->initPatternBlueprintEntity();

        ### Condition
        if ($blueprint->getStar3() > 0) :
            if ($pattern->getStar3() === $blueprint->getStar3()) :
                $progress->setIsFullStar3(true);
            else :
                $progress->setIsFullStar3(false);
            endif;
        else :
            ### Default
            $progress->setIsFullStar3(false);
        endif;
    }

    public static function toggleIsFullStar4(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $blueprint  = $event->initBlueprintEntity();
        $pattern    = $event->initPatternBlueprintEntity();

        ### Condition
        if ($blueprint->getStar4() > 0) :
            if ($pattern->getStar4() === $blueprint->getStar4()) :
                $progress->setIsFullStar4(true);
            else :
                $progress->setIsFullStar4(false);
            endif;
        else :
            ### Default
            $progress->setIsFullStar4(false);
        endif;
    }

    public static function toggleIsFullStar5(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $blueprint  = $event->initBlueprintEntity();
        $pattern    = $event->initPatternBlueprintEntity();

        ### Condition
        if ($blueprint->getStar5() > 0) :
            if ($pattern->getStar5() === $blueprint->getStar5()) :
                $progress->setIsFullStar5(true);
            else :
                $progress->setIsFullStar5(false);
            endif;
        else :
            ### Default
            $progress->setIsFullStar5(false);
        endif;
    }

    public static function toggleIsFullStar6(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $blueprint  = $event->initBlueprintEntity();
        $pattern    = $event->initPatternBlueprintEntity();

        ### Condition
        if ($blueprint->getStar6() > 0) :
            if ($pattern->getStar6() === $blueprint->getStar6()) :
                $progress->setIsFullStar6(true);
            else :
                $progress->setIsFullStar6(false);
            endif;
        else :
            ### Default
            $progress->setIsFullStar6(false);
        endif;
    }

    public static function toggleIsFullStarBlueprint(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $blueprint  = $event->initBlueprintEntity();
        $pattern    = $event->initPatternBlueprintEntity();

        ### Condition
        if ($blueprint->getTotal() > 0) :
            if ($pattern->getTotal() === $blueprint->getTotal()) :
                $progress->setIsFullBlueprint(true);
            else :
                $progress->setIsFullBlueprint(false);
            endif;
        else :
            ### Default
            $progress->setIsFullBlueprint(false);
        endif;
    }

    /** UPGRADES */

    public static function toggleIsFullSpeed(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $garage     = $event->initGarageEntity();
        $level      = $garage->getLevel();
        $upgrade    = $garage->getUpgrade()->getSpeed();
        $pattern    = (int) $event->getUpgradePattern()['level'];

        ### Conditions
        if ($upgrade < $level):
            $progress
                ->setIsToInstallSpeed(true)
                ->setIsFullSpeed(false)
                ->setIsToInstallUpgrade(true)
                ->setIsFullUpgrade(false)
            ;
        endif;

        if ($upgrade === $level && $upgrade < $pattern):
            $progress
                ->setIsToInstallSpeed(false)
                ->setIsFullSpeed(false)
                ->setIsFullUpgrade(false)
            ;
        elseif ($upgrade === $level && $upgrade === $pattern):
            $progress
                ->setIsToInstallSpeed(false)
                ->setIsFullSpeed(true)
            ;
        endif;
    }

    public static function toggleIsFullAcceleration(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $garage     = $event->initGarageEntity();
        $level      = $garage->getLevel();
        $upgrade    = $garage->getUpgrade()->getAcceleration();
        $pattern    = (int) $event->getUpgradePattern()['level'];

        ### Conditions
        if ($upgrade < $level):
            $progress
                ->setIsToInstallAcceleration(true)
                ->setIsFullAcceleration(false)
                ->setIsToInstallUpgrade(true)
                ->setIsFullUpgrade(false)
            ;
        endif;

        if ($upgrade === $level && $upgrade < $pattern):
            $progress
                ->setIsToInstallAcceleration(false)
                ->setIsFullAcceleration(false)
                ->setIsFullUpgrade(false)
            ;
        elseif ($upgrade === $level && $upgrade === $pattern):
            $progress
                ->setIsToInstallAcceleration(false)
                ->setIsFullAcceleration(true)
            ;
        endif;
    }

    public static function toggleIsFullHandling(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $garage     = $event->initGarageEntity();
        $level      = $garage->getLevel();
        $upgrade    = $garage->getUpgrade()->getHandling();
        $pattern    = (int) $event->getUpgradePattern()['level'];

        ### Conditions
        if ($upgrade < $level):
            $progress
                ->setIsToInstallHandling(true)
                ->setIsFullHandling(false)
                ->setIsToInstallUpgrade(true)
                ->setIsFullUpgrade(false)
            ;
        endif;

        if ($upgrade === $level && $upgrade < $pattern):
            $progress
                ->setIsToInstallHandling(false)
                ->setIsFullHandling(false)
                ->setIsFullUpgrade(false)
            ;
        elseif ($upgrade === $level && $upgrade === $pattern):
            $progress
                ->setIsToInstallHandling(false)
                ->setIsFullHandling(true)
            ;
        endif;
    }

    public static function toggleIsFullNitro(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $garage     = $event->initGarageEntity();
        $level      = $garage->getLevel();
        $upgrade    = $garage->getUpgrade()->getNitro();
        $pattern    = (int) $event->getUpgradePattern()['level'];

        ### Conditions
        if ($upgrade < $level):
            $progress
                ->setIsToInstallNitro(true)
                ->setIsFullNitro(false)
                ->setIsToInstallUpgrade(true)
                ->setIsFullUpgrade(false)
            ;
        endif;

        if ($upgrade === $level && $upgrade < $pattern):
            $progress
                ->setIsToInstallNitro(false)
                ->setIsFullNitro(false)
                ->setIsFullUpgrade(false)
            ;
        elseif ($upgrade === $level && $upgrade === $pattern):
            $progress
                ->setIsToInstallNitro(false)
                ->setIsFullNitro(true)
            ;
        endif;
    }

    public static function toggleIsFullUpgrade(GarageProgressEvent $event): void
    {
        ### Variables
        $progress = $event->initProgressEntity();
        if (
            $progress->isFullSpeed() &&
            $progress->isFullAcceleration() &&
            $progress->isFullHandling() &&
            $progress->isFullNitro()
        ):
            $progress->setIsFullUpgrade(true);
        else:
            $progress->setIsFullUpgrade(false);
        endif;
    }

    public static function toggleIsFullCommon(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $garage     = $event->initGarageEntity();
        $level      = $garage->getLevel();
        $upgrade    = $garage->getUpgrade()->getCommon();
        $pattern    = ((int) $event->getUpgradePattern()['common']['speed'] * 4);

        ### Conditions
        if ($upgrade < $pattern && $level > 2):
            $progress
                ->setIsToInstallCommon(true)
                ->setIsFullCommon(false)
                ->setIsFullImport(false)
            ;
        endif;
        if ($upgrade === $pattern):
            $progress
                ->setIsToInstallCommon(false)
                ->setIsFullCommon(true)
            ;
        endif;
    }

    public static function toggleIsFullRare(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $garage     = $event->initGarageEntity();
        $level      = $garage->getLevel();
        $upgrade    = $garage->getUpgrade()->getRare();
        $pattern    = ((int) $event->getUpgradePattern()['rare']['speed'] * 4);

        ### Conditions
        if ($upgrade < $pattern && $level > 2):
            $progress
                ->setIsToInstallRare(true)
                ->setIsFullRare(false)
                ->setIsFullImport(false)
            ;
        endif;
        if ($upgrade === $pattern):
            $progress
                ->setIsToInstallRare(false)
                ->setIsFullRare(true)
            ;
        endif;
    }

    public static function toggleIsFullEpic(GarageProgressEvent $event): void
    {
        ### Variables
        $progress   = $event->initProgressEntity();
        $garage     = $event->initGarageEntity();
        $epic       = $garage->getEpic();
        $level      = $garage->getLevel();
        $upgrade    = $garage->getUpgrade()->getEpic();
        $pattern    = ((int) $event->getUpgradePattern()['epic']['speed'] * 4);

        ### Conditions
        if ($level > 8 && $epic > 0 && $upgrade < $pattern):
            $progress
                ->setIsToInstallEpic(true)
                ->setIsFullEpic(false)
                ->setIsFullImport(false)
            ;
        endif;
        if ($upgrade === $pattern):
            $progress
                ->setIsToInstallEpic(false)
                ->setIsFullEpic(true)
            ;
        endif;
    }

    public static function toggleIsFullImport(GarageProgressEvent $event): void
    {
        ### Variables
        $progress = $event->initProgressEntity();
        if (
            $progress->isFullCommon() &&
            $progress->isFullRare() &&
            $progress->isFullEpic()
        ):
            $progress->setIsFullImport(true);
        else:
            $progress->setIsFullImport(false);
        endif;
    }

    /** EVO */

    public static function toggleIsFullEvo(GarageProgressEvent $event): void
    {
        ### Variables
        $garage     = $event->initGarageEntity();
        $status     = $event->initStatusEntity();
        $progress   = $event->initProgressEntity();

        ### Condition
        if ($status->isEvo()) :
            if ($garage->getEvo() === 24) :
                $progress->setIsFullEvo(true);
            endif;
        else :
            ### Default
            $progress->setIsFullEvo(false);
        endif;
    }

    /** TO GOLD */

    public static function toggleIsToGold(GarageProgressEvent $event): void
    {
        ### Variables
        $garage         = $event->initGarageEntity();
        $epic           = $garage->getEpic();
        $progress       = $event->initProgressEntity();
        $status         = $event->initStatusEntity();
        $pattern        = $event->getUpgradePattern();
        $patternEpic    = ((int) $pattern['epic']['speed'] * 4);

        ### Conditions
        if ($progress->isFullBlueprint()) :
            if (!$status->isGold()) :
                if ($epic === $patternEpic) :
                    $progress->setIsToGold(true);
                endif;
            endif;
        else :
            ### Default
            $progress->setIsToGold(false);
        endif;

        ### Already Gold
        if ($status->isGold()) :
            $progress->setIsToGold(false);
        endif;
    }
}
