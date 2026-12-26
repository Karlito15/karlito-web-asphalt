<?php

declare(strict_types=1);

namespace App\EventListener\Progress;

use App\Event\GarageProgressEvent;
use App\Infrastructure\Service\Event\Progress;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final readonly class BlueprintListener
{
    public function __construct(
        protected Progress $progress,
    )
    {}

    /**
     * Vérifie pour chaque étoile si le nombre de cartes nécessaires est atteint
     *
     * @param GarageProgressEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageProgressEvent::class, priority: 8900)]
    public function onUpdateBlueprint(GarageProgressEvent $event): void
    {
        $this->progress::toggleIsFullStar1($event);
        $this->progress::toggleIsFullStar2($event);
        $this->progress::toggleIsFullStar3($event);
        $this->progress::toggleIsFullStar4($event);
        $this->progress::toggleIsFullStar5($event);
        $this->progress::toggleIsFullStar6($event);
    }

    /**
     * Vérifie si le nombre total de cartes est atteint
     *
     * @param GarageProgressEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageProgressEvent::class, priority: 8800)]
    public function onUpdateFullBlueprint(GarageProgressEvent $event): void
    {
        $this->progress::toggleIsFullStarBlueprint($event);
    }
}
