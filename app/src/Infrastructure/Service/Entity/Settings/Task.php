<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Settings;

use App\Entity\SettingTask;

final class Task
{
    /**
     * Crée une entité SettingTask
     *
     * @param array $datas
     * @return SettingTask
     */
    public static function create(array $datas): SettingTask
    {
        $entity = new SettingTask();
        $entity->setName($datas["Name"]);

        return $entity;
    }

    /**
     * Mets à jour une entité SettingTask
     *
     * @param SettingTask $entity
     * @param array $datas
     * @return SettingTask
     */
    public static function update(SettingTask $entity, array $datas): SettingTask
    {
        $entity->setName($datas["Name"]);

        return $entity;
    }
}
