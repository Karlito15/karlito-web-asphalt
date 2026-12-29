<?php

namespace App\Infrastructure\Service\Event;

use App\Entity\GarageApp;
use App\Entity\SettingBrand;
use App\Event\SettingBrandEvent;
use Doctrine\ORM\EntityManagerInterface;

final readonly class Brand
{
    public static function byBrand(SettingBrandEvent $event, EntityManagerInterface $manager): void
    {
        if ($event->initGarageEntity()->getSettingBrand() instanceof SettingBrand)
        {
            /** On sélectionne la marque */
            $brand  = $manager->getRepository(SettingBrand::class)->findOneBy(['name' => $event->getBrandName()]);

            /** On sélectionne la marque */
            $cout = $manager->getRepository(GarageApp::class)->number($event->getBrandName());

            /** Met à jour la colonne Number */
            if ($brand) {
                $brand->setNumber($cout);
            }
        }
    }
}
