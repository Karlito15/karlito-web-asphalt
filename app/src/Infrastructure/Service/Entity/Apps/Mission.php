<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Apps;

use App\Entity\MissionApp;
use App\Entity\SettingTask;
use App\Entity\SettingType;
use Doctrine\ORM\EntityManagerInterface;

class Mission
{
    public static function create(EntityManagerInterface $entityManager, array $datas): MissionApp
    {
        $entity = new MissionApp();
        self::setter($entity, $datas, $entityManager);

        return $entity;
    }

    public static function update(EntityManagerInterface $entityManager, MissionApp $entity, array $datas): MissionApp
    {
        self::setter($entity, $datas, $entityManager);

        return $entity;
    }

    /** PRIVATE METHOD */

    /**
     * @param MissionApp $entity
     * @param array $datas
     * @param EntityManagerInterface $manager
     * @return void
     */
    private static function setter(MissionApp $entity, array $datas, EntityManagerInterface $manager): void
    {
        $entity->setWeek((int) $datas['Week']);
//        $entity->setRegion($datas['Region']);     String > to > Array
//        $entity->setTrack($datas['Track']);       String > to > Array
//        $entity->setClass($datas['Class']);       String > to > Array
        $entity->setBrand($datas['Brand']);
        $entity->setDescription($datas['Description']);
        $entity->setSuccess((int) $datas['Success']);
        $entity->setTarget((int) $datas['Target']);
        $entity->setIsFinished(false);
        $entity->setPoints(0);
        $entity->setTask($manager->getRepository(SettingTask::class)->findOneBy(['name' => $datas['Task']]));
        $entity->setType($manager->getRepository(SettingType::class)->findOneBy(['name' => $datas['Type']]));
    }
}
