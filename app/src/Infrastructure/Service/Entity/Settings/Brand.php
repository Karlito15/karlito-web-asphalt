<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Settings;

use App\Entity\SettingBrand;

final class Brand
{
    /**
     * Crée une entité SettingBrand
     *
     * @param array $datas
     * @return SettingBrand
     */
    public static function create(array $datas): SettingBrand
    {
        $entity = new SettingBrand();
        $entity->setName($datas['Name']);

        return $entity;
    }

    /**
     * Mets à jour une entité SettingBrand
     *
     * @param SettingBrand $entity
     * @param array $datas
     * @return SettingBrand
     */
    public static function update(SettingBrand $entity, array $datas): SettingBrand
    {
        $entity->setName($datas['Name']);

        return $entity;
    }
}
