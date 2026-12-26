<?php

declare(strict_types=1);

namespace App\EventListener\Garage;

use App\Event\GarageAppEvent;
use App\Infrastructure\Service\Event\Level;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final readonly class LevelListener
{
    public function __construct(
        protected Level $level,
    )
    {}

    /**
     * Met à jour automatiquement le Level de la voiture
     *
     * @param GarageAppEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageAppEvent::class, priority: 6900)]
    public function onUpdateLevel(GarageAppEvent $event): void
    {
        $this->level::updateLevel($event);
    }
}
