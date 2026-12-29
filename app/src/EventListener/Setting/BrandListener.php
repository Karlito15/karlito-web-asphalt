<?php

declare(strict_types=1);

namespace App\EventListener\Setting;

use App\Event\SettingBrandEvent;
use App\Infrastructure\Service\Event\Brand;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final class BrandListener
{
    public function __construct(
        protected Brand $brand,
        protected EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * Compte le nombre de voitures par Brand
     *
     * @param SettingBrandEvent $event
     * @return void
     */
    #[AsEventListener(event: SettingBrandEvent::class, priority: 1900)]
    public function onUpdateBrand(SettingBrandEvent $event): void
    {
        $this->brand::byBrand($event, $this->entityManager);
    }
}
