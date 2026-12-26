<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Event;

use App\Event\GarageAppEvent;

final readonly class Cost
{
    public static function updateAmount(GarageAppEvent $event): void
    {
        dd($event);
    }

    public static function updateDue(GarageAppEvent $event): void
    {
        dd($event);
    }
    public static function updatePaid(GarageAppEvent $event): void
    {
        dd($event);
    }
}
