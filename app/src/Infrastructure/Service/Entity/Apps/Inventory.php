<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Apps;

use App\Entity\InventoryApp;

class Inventory
{
    public static function create(array $datas): InventoryApp
    {
        $entity = new InventoryApp();
        $entity->setCategory($datas['Category']);
        $entity->setLabel($datas['Label']);
        $entity->setValue((int) $datas['Value']);
        $entity->setFilter($datas['Filter']);
        $entity->setPosition((int) $datas['Position']);
        $entity->setActive((bool) $datas['Active']);

        return $entity;
    }

    public static function update(InventoryApp $entity, array $datas): InventoryApp
    {
        $entity->setCategory($datas['Category']);
        $entity->setLabel($datas['Label']);
        $entity->setFilter($datas['Filter']);
        $entity->setPosition($datas['Position']);
        $entity->setValue($datas['Value']);
        $entity->setActive($datas['Active']);

        return $entity;
    }
}
