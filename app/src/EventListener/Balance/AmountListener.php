<?php

declare(strict_types=1);

namespace App\EventListener\Balance;

use App\Event\GarageAppEvent;
use App\Infrastructure\Service\Event\BalanceAmount;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final class AmountListener
{
    public function __construct(
        protected BalanceAmount $amount,
    ) {
    }

    /**
     * @param GarageAppEvent $event
     * @return void
     */
    #[AsEventListener(event: GarageAppEvent::class, priority: 7900)]
    public function onUpdateAmount(GarageAppEvent $event): void
    {
        $this->amount::updateAmount($event);
    }
}
