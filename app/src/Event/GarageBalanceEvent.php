<?php

declare(strict_types=1);

namespace App\Event;

use App\Entity\GarageApp;
use App\Entity\GarageBalanceAmount;
use App\Entity\GarageBalanceDue;
use App\Entity\GarageBalancePaid;

final readonly class GarageBalanceEvent
{
    public function __construct(
        protected GarageApp $app,
    ) {
        dd('GarageBalanceEvent');
    }

    public function initGarageEntity(): GarageApp
    {
        return $this->app;
    }

    public function initAmountEntity(): GarageBalanceAmount
    {
        return $this->initGarageEntity()->getAmount();
    }

    public function initDueEntity(): GarageBalanceDue
    {
        return $this->initGarageEntity()->getDue();
    }

    public function initPaidEntity(): GarageBalancePaid
    {
        return $this->initGarageEntity()->getPaid();
    }
}
