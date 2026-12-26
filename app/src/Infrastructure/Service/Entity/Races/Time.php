<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Races;

use App\Entity\RaceTime;

class Time
{
    public static function create(array $datas): RaceTime
    {
        $entity = new RaceTime();
        $entity->setValue((int) $datas["Value"]);

        return $entity;
    }

    public static function update(RaceTime $entity, array $datas): RaceTime
    {
        $entity->setValue((int) $datas["Value"]);

        return $entity;
    }
}
