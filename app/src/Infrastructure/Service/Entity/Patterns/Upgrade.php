<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Patterns;

use App\Entity\PatternUpgrade;

class Upgrade
{
    /**
     * Crée une entité PatternUpgrade
     *
     * @param array $datas
     * @return PatternUpgrade
     */
    public static function create(array $datas): PatternUpgrade
    {
        $s1 = explode('-', $datas['UpgStar1']);
        $s2 = explode('-', $datas['UpgStar2']);
        $s3 = explode('-', $datas['UpgStar3']);
        $s4 = explode('-', $datas['UpgStar4']);
        $s5 = explode('-', $datas['UpgStar5']);
        $s6 = explode('-', $datas['UpgStar6']);

        $entity = new PatternUpgrade();
        $entity->setName($datas['SlugUpg']);
        $entity->setStar1([
            'level' => $s1[0],
            'common' => ['speed' => $s1[1], 'acceleration' => $s1[2], 'handling' => $s1[2], 'nitro' => $s1[1]],
            'rare' => ['speed' => $s1[3], 'acceleration' => $s1[4], 'handling' => $s1[4], 'nitro' => $s1[3]],
            'epic' => ['speed' => $s1[5], 'acceleration' => $s1[6], 'handling' => $s1[6], 'nitro' => $s1[5]],
        ]);
        $entity->setStar2([
            'level' => $s2[0],
            'common' => ['speed' => $s2[1], 'acceleration' => $s2[2], 'handling' => $s2[2], 'nitro' => $s2[1]],
            'rare' => ['speed' => $s2[3], 'acceleration' => $s2[4], 'handling' => $s2[4], 'nitro' => $s2[3]],
            'epic' => ['speed' => $s2[5], 'acceleration' => $s2[6], 'handling' => $s2[6], 'nitro' => $s2[5]],
        ]);
        $entity->setStar3([
            'level' => $s3[0],
            'common' => ['speed' => $s3[1], 'acceleration' => $s3[2], 'handling' => $s3[2], 'nitro' => $s3[1]],
            'rare' => ['speed' => $s3[3], 'acceleration' => $s3[4], 'handling' => $s3[4], 'nitro' => $s3[3]],
            'epic' => ['speed' => $s3[5], 'acceleration' => $s3[6], 'handling' => $s3[6], 'nitro' => $s3[5]],
        ]);
        $entity->setStar4([
            'level' => $s4[0],
            'common' => ['speed' => $s4[1], 'acceleration' => $s4[2], 'handling' => $s4[2], 'nitro' => $s4[1]],
            'rare' => ['speed' => $s4[3], 'acceleration' => $s4[4], 'handling' => $s4[4], 'nitro' => $s4[3]],
            'epic' => ['speed' => $s4[5], 'acceleration' => $s4[6], 'handling' => $s4[6], 'nitro' => $s4[5]],
        ]);
        $entity->setStar5([
            'level' => $s5[0],
            'common' => ['speed' => $s5[1], 'acceleration' => $s5[2], 'handling' => $s5[2], 'nitro' => $s5[1]],
            'rare' => ['speed' => $s5[3], 'acceleration' => $s5[4], 'handling' => $s5[4], 'nitro' => $s5[3]],
            'epic' => ['speed' => $s5[5], 'acceleration' => $s5[6], 'handling' => $s5[6], 'nitro' => $s5[5]],
        ]);
        $entity->setStar6([
            'level' => $s6[0],
            'common' => ['speed' => $s6[1], 'acceleration' => $s6[2], 'handling' => $s6[2], 'nitro' => $s6[1]],
            'rare' => ['speed' => $s6[3], 'acceleration' => $s6[4], 'handling' => $s6[4], 'nitro' => $s6[3]],
            'epic' => ['speed' => $s6[5], 'acceleration' => $s6[6], 'handling' => $s6[6], 'nitro' => $s6[5]],
        ]);

        return $entity;
    }

    /**
     * Mets à jour une entité PatternUpgrade
     *
     * @param PatternUpgrade $entity
     * @param array $datas
     * @return PatternUpgrade
     */
    public static function update(PatternUpgrade $entity, array $datas): PatternUpgrade
    {
        $entity->setName('');
        $entity->setStar1([]);
        $entity->setStar2([]);
        $entity->setStar3([]);
        $entity->setStar4([]);
        $entity->setStar5([]);
        $entity->setStar6([]);

        return $entity;
    }
}
