<?php

declare(strict_types=1);

namespace App\EventListener\Progress;

use App\Event\GarageProgressEvent;
use App\Infrastructure\Service\Event\Progress;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final readonly class UpgradeListener
{
    public function __construct(
        protected Progress $progress,
    )
    {}

    /**
     * Vérifie si chacune des upgrades sont installées
     *
     * @param GarageProgressEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageProgressEvent::class, priority: 7900)]
    public function onUpdateUpgrade(GarageProgressEvent $event): void
    {
        $this->progress::toggleIsFullSpeed($event);
        $this->progress::toggleIsFullAcceleration($event);
        $this->progress::toggleIsFullHandling($event);
        $this->progress::toggleIsFullNitro($event);
    }

    /**
     * Vérifie si chacun des imports sont installés
     *
     * @param GarageProgressEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageProgressEvent::class, priority: 7800)]
    public function onUpdateImport(GarageProgressEvent $event): void
    {
        $this->progress::toggleIsFullCommon($event);
        $this->progress::toggleIsFullRare($event);
        $this->progress::toggleIsFullEpic($event);
    }

    /**
     * Vérifie si toutes les upgrades sont installées
     *
     * @param GarageProgressEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageProgressEvent::class, priority: 7700)]
    public function onUpdateFullUpgrade(GarageProgressEvent $event): void
    {
        $this->progress::toggleIsFullUpgrade($event);
    }

    /**
     * Vérifie si tous les imports sont installés
     *
     * @param GarageProgressEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageProgressEvent::class, priority: 7600)]
    public function onUpdateFullImport(GarageProgressEvent $event): void
    {
        $this->progress::toggleIsFullImport($event);
    }
}
