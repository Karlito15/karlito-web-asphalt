<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Races;

use App\Entity\RaceMode;

class Mode
{
    public static function create(array $datas): RaceMode
    {
        $entity = new RaceMode();
        $entity->setName($datas["Name"]);

        return $entity;
    }

    public static function update(RaceMode $entity, array $datas): RaceMode
    {
        $entity->setName($datas["Name"]);

        return $entity;
    }
}
