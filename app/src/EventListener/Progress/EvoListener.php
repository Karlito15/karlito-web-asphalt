<?php

declare(strict_types=1);

namespace App\EventListener\Progress;

use App\Event\GarageProgressEvent;
use App\Infrastructure\Service\Event\Progress;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final readonly class EvoListener
{
    public function __construct(
        protected Progress $progress,
    )
    {}

    /**
     * Vérifie si la voiture est déclarée Evo & si toutes les évolutions sont récupérées
     *
     * @param GarageProgressEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageProgressEvent::class, priority: 3900)]
    public function onUpdateEvo(GarageProgressEvent $event): void
    {
        $this->progress::toggleIsFullEvo($event);
    }
}
