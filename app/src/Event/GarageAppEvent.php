<?php

declare(strict_types=1);

namespace App\Event;

use App\Entity\GarageApp;

final readonly class GarageAppEvent
{
    public function __construct(
        protected GarageApp $app,
    ) {}

    public function initGarageEntity(): GarageApp
    {
        return $this->app;
    }
}
