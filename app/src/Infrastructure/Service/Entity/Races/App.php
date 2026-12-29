<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Entity\Races;

use App\Entity\RaceApp;
use App\Entity\RaceMode;
use App\Entity\RaceSeason;
use App\Entity\RaceTime;
use App\Entity\RaceTrack;
use Doctrine\ORM\EntityManagerInterface;

class App
{
    public static function create(EntityManagerInterface $entityManager,array $datas): RaceApp
    {
        $entity = new RaceApp();
        self::setter($entity, $datas, $entityManager);

        return $entity;
    }

    public static function update(EntityManagerInterface $entityManager,RaceApp $entity, array $datas): RaceApp
    {
        self::setter($entity, $datas, $entityManager);

        return $entity;
    }

    /** PRIVATE METHOD */

    /**
     * @param RaceApp $entity
     * @param array $datas
     * @param EntityManagerInterface $manager
     * @return void
     */
    private static function setter(RaceApp $entity, array $datas, EntityManagerInterface $manager): void
    {
        $entity->setIsFinished(true);
        $entity->setOrderRace((int) $datas['OrderRace']);
        $entity->setMode($manager->getRepository(RaceMode::class)->findOneBy(['name' => $datas['Mode']]));
        $entity->setSeason($manager->getRepository(RaceSeason::class)->findOneBy(['name' => $datas['Season']]));
        $entity->setTime($manager->getRepository(RaceTime::class)->findOneBy(['value' => $datas['Time']]));
        $entity->setTrack($manager->getRepository(RaceTrack::class)->findOneBy(['nameEnglish' => $datas['Track']]));
    }
}
