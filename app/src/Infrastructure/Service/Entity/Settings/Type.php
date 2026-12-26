<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Settings;

use App\Entity\SettingType;

final class Type
{
    /**
     * Crée une entité SettingType
     *
     * @param array $datas
     * @return SettingType
     */
    public static function create(array $datas): SettingType
    {
        $entity = new SettingType();
        $entity->setName($datas["Name"]);

        return $entity;
    }

    /**
     * Mets à jour une entité SettingType
     *
     * @param SettingType $entity
     * @param array $datas
     * @return SettingType
     */
    public static function update(SettingType $entity, array $datas): SettingType
    {
        $entity->setName($datas["Name"]);

        return $entity;
    }
}
