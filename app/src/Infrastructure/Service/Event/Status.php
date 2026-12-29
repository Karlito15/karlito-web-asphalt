<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Event;

use App\Event\GarageStatusEvent;

final readonly class Status
{
    /**
     * @param GarageStatusEvent $event
     * @return void
     */
    public static function toggleUnblock(GarageStatusEvent $event): void
    {
        ### Variables
        $status     = $event->initStatusEntity();
        $isKey      = $event->isNeedKey();
        $current    = $event->getCurrent();
        $target     = $event->getTarget();

        ### Condition
        /** Pas de Clé nécessaire ; Uniquement Blueprint */
        if ($isKey === false) :
            if ($current === $target) :
                $status->setIsUnblock(true);
            else :
                $status->setIsUnblock(false);
            endif;
        endif;
        /** Clé Obligatoire */
        if ($isKey === true) :
            if ($current > $target) :
                $status->setIsUnblock(true);
            else :
                $status->setIsUnblock(false);
            endif;
        endif;
    }

    public static function toggleGold(GarageStatusEvent $event): void
    {
        ### Variables
        $status     = $event->initStatusEntity();
        $progress   = $event->initProgressEntity();

        ### Conditions
        if (
            $progress->isFullBlueprint() &&
            $progress->isFullSpeed() &&
            $progress->isFullAcceleration() &&
            $progress->isFullHandling() &&
            $progress->isFullNitro() &&
            $progress->isFullCommon() &&
            $progress->isFullRare() &&
            $progress->isFullEpic()
        ) :
            $status->setIsGold(true);
        else :
            $status->setIsGold(false);
        endif;
    }
}
