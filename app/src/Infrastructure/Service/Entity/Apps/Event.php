<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Apps;

use App\Entity\EventApp;

class Event
{
    public static function create(array $datas): EventApp
    {
        $entity = new EventApp();
        $entity->setStartedAt(new \DateTimeImmutable('now'));
        $entity->setEndedAt(new \DateTimeImmutable('now'));
        $entity->setName($datas['name']);
        $entity->setStepNumber(15);
        $entity->setConfiguration([]);

        return $entity;
    }

    public static function update(EventApp $entity, array $datas): EventApp
    {
        $entity->setStartedAt(new \DateTimeImmutable('now'));
        $entity->setEndedAt(new \DateTimeImmutable('now'));
        $entity->setName($datas['name']);
        $entity->setStepNumber(15);
        $entity->setConfiguration([]);

        return $entity;
    }
}
