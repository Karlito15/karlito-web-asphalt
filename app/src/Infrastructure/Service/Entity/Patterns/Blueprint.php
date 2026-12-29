<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Patterns;

use App\Entity\PatternBlueprint;

class Blueprint
{
    /**
     * Crée une entité SettingBrand
     *
     * @param array $datas
     * @return PatternBlueprint
     */
    public static function create(array $datas): PatternBlueprint
    {
        $entity = new PatternBlueprint();
        $entity->setStar1((int) $datas['BptStar1']);
        $entity->setStar2((int) $datas['BptStar2']);
        $entity->setStar3((int) $datas['BptStar3']);
        $entity->setStar4((int) $datas['BptStar4']);
        $entity->setStar5((int) $datas['BptStar5']);
        $entity->setStar6((int) $datas['BptStar6']);
        $entity->setTotal();

        return $entity;
    }

    /**
     * Mets à jour une entité PatternBlueprint
     *
     * @param PatternBlueprint $entity
     * @param array $datas
     * @return PatternBlueprint
     */
    public static function update(PatternBlueprint $entity, array $datas): PatternBlueprint
    {
        $entity->setStar1((int) $datas['BptStar1']);
        $entity->setStar2((int) $datas['BptStar2']);
        $entity->setStar3((int) $datas['BptStar3']);
        $entity->setStar4((int) $datas['BptStar4']);
        $entity->setStar5((int) $datas['BptStar5']);
        $entity->setStar6((int) $datas['BptStar6']);
        $entity->setTotal();

        return $entity;
    }
}
