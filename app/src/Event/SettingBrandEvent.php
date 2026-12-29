<?php

declare(strict_types=1);

namespace App\Event;

use App\Entity\GarageApp;
use App\Entity\SettingBrand;

final readonly class SettingBrandEvent
{
    public function __construct(
        protected GarageApp $app,
        protected SettingBrand $brand,
    ) {
    }

    public function initGarageEntity(): GarageApp
    {
        return $this->app;
    }

    public function getBrandName(): string
    {
        return $this->brand->getName();
    }
}
