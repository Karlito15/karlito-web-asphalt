<?php

declare(strict_types=1);

namespace App\EventListener\Progress;

use App\Event\GarageProgressEvent;
use App\Infrastructure\Service\Event\Progress;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final readonly class GoldListener
{
    public function __construct(
        protected Progress $progress,
    )
    {}

    /**
     * Vérifie si toutes les pièces de la voiture sont récupérées et prêtes à être installées
     *
     * @param GarageProgressEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageProgressEvent::class, priority: 4900)]
    public function onUpdateIsToGold(GarageProgressEvent $event): void
    {
        $this->progress::toggleIsToGold($event);
    }
}
