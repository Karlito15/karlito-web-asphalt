<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Patterns;

use App\Entity\PatternCost;

class Cost
{
    /**
     * Crée une entité SettingBrand
     *
     * @param array $datas
     * @return PatternCost
     */
    public static function create(array $datas): PatternCost
    {
        $entity = new PatternCost();
        $entity->setName($datas['SlugCost']);
        $entity->setLevel01((int) $datas['Level01']);
        $entity->setLevel02((int) $datas['Level02']);
        $entity->setLevel03((int) $datas['Level03']);
        $entity->setLevel04((int) $datas['Level04']);
        $entity->setLevel05((int) $datas['Level05']);
        $entity->setLevel06((int) $datas['Level06']);
        $entity->setLevel07((int) $datas['Level07']);
        $entity->setLevel08((int) $datas['Level08']);
        $entity->setLevel09((int) $datas['Level09']);
        $entity->setLevel10((int) $datas['Level10']);
        $entity->setLevel11((int) $datas['Level11']);
        $entity->setLevel12((int) $datas['Level12']);
        $entity->setLevel13((int) $datas['Level13']);
        $entity->setCommon((int) $datas['CostCommon']);
        $entity->setRare((int) $datas['CostRare']);
        $entity->setEpic((int) $datas['CostEpic']);

        return $entity;
    }

    /**
     * Mets à jour une entité PatternCost
     *
     * @param PatternCost $entity
     * @param array $datas
     * @return PatternCost
     */
    public static function update(PatternCost $entity, array $datas): PatternCost
    {
        $entity->setName('');
        $entity->setLevel01(0);
        $entity->setLevel02(0);
        $entity->setLevel03(0);
        $entity->setLevel04(0);
        $entity->setLevel05(0);
        $entity->setLevel06(0);
        $entity->setLevel07(0);
        $entity->setLevel08(0);
        $entity->setLevel09(0);
        $entity->setLevel10(0);
        $entity->setLevel11(0);
        $entity->setLevel12(0);
        $entity->setLevel13(0);
        $entity->setCommon(0);
        $entity->setRare(0);
        $entity->setEpic(0);

        return $entity;
    }
}
