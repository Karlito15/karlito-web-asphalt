<?php

declare(strict_types=1);

namespace App\EventListener\Status;

use App\Event\GarageStatusEvent;
use App\Infrastructure\Service\Event\Status;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final readonly class GoldListener
{
    public function __construct(
        protected Status $status,
    )
    {}

    /**
     * Vérifie si toutes les pièces sont installées
     *
     * @param GarageStatusEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageStatusEvent::class, priority: 5900)]
    public function onUpdateGold(GarageStatusEvent $event): void
    {
        $this->status::toggleGold($event);
    }
}
