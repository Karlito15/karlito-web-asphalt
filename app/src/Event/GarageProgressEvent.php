<?php

declare(strict_types=1);

namespace App\Event;

use App\Entity\GarageApp;
use App\Entity\GarageBlueprint;
use App\Entity\GarageProgress;
use App\Entity\GarageStatus;
use App\Entity\PatternBlueprint;

final readonly class GarageProgressEvent
{
    public function __construct(
        protected GarageApp $app,
    ) {}

    public function initGarageEntity(): GarageApp
    {
        return $this->app;
    }

    public function initBlueprintEntity(): GarageBlueprint
    {
        return $this->app->getBlueprint();
    }

    public function initProgressEntity(): GarageProgress
    {
        return $this->app->getProgress();
    }

    public function initStatusEntity(): GarageStatus
    {
        return $this->app->getStatus();
    }

    public function initPatternBlueprintEntity(): PatternBlueprint
    {
        return $this->app->getPatternBlueprint();
    }

    public function getUpgradePattern(): array
    {
        return match ($this->initGarageEntity()->getStars()) {
            3 => $this->initGarageEntity()->getPatternUpgrade()->getStar3(),
            4 => $this->initGarageEntity()->getPatternUpgrade()->getStar4(),
            5 => $this->initGarageEntity()->getPatternUpgrade()->getStar5(),
            6 => $this->initGarageEntity()->getPatternUpgrade()->getStar6(),
        };
    }

    /**
     * Retourne la valeur de GarageBlueprint Star 1
     *
     * @return int
     */
    public function getCurrent(): int
    {
        return $this->initBlueprintEntity()->getStar1();
    }

    /**
     * Retourne la valeur de PatternBlueprint Star 1
     *
     * @return int
     */
    public function getTarget(): int
    {
        return $this->initPatternBlueprintEntity()->getStar1();
    }

    /**
     * Retourne la valeur de GarageStatus isNeedKey
     *
     * @return bool
     */
    public function isNeedKey(): bool
    {
        return $this->initStatusEntity()->isNeedKey();
    }
}
