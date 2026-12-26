<?php

declare(strict_types=1);

namespace App\Event;

use App\Entity\GarageApp;

final readonly class StatisticalDashboardEvent
{
    public function __construct(
        protected GarageApp $garage,
    ) {}

    /**
     * @return GarageApp
     */
    public function getGarage(): GarageApp
    {
        return $this->garage;
    }

    ### Begin::Setting Brand
    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->garage->getSettingBrand()->getName();
    }
    ### End::Setting Brand


    ### Begin::Setting Class
//    /**
//     * @return string
//     */
//    public function getValue(): string
//    {
//        return $this->garage->getSettingClass()->getValue();
//    }
    ### End::Setting Class

    /**
     * Retourne une liste de lettre pour désigner les Class
     *
     * @return string[]
     */
    public function getClassList(): array
    {
        return ['D', 'C', 'B', 'A', 'S'];
    }
}
