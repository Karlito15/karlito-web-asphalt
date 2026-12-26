<?php

declare(strict_types=1);

namespace App\EventListener\Status;

use App\Event\GarageStatusEvent;
use App\Infrastructure\Service\Event\Status;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final readonly class UnblockListener
{
    public function __construct(
        protected Status $status,
    )
    {}

    /**
     * Vérifie si le nombre de cartes pour la première étoile est atteint
     *
     * @param GarageStatusEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageStatusEvent::class, priority: 9000)]
    public function onUpdateUnblock(GarageStatusEvent $event): void
    {
        $this->status::toggleUnblock($event);
    }
}
