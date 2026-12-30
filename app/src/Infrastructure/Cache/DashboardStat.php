<?php

declare(strict_types=1);

namespace App\Infrastructure\Cache;

use App\Infrastructure\Service\Stat\Garage;
use Psr\Cache\InvalidArgumentException;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

//use Symfony\Component\DependencyInjection\Attribute\Target;
//use Symfony\Contracts\Cache\TagAwareCacheInterface;

final readonly class DashboardStat
{
    public function __construct(
        private CacheInterface $cache,
        private Garage $service,
//        #[Target('cache.garage.stat')] private TagAwareCacheInterface $tagAware,
    ) {}

    /**
     * @throws InvalidArgumentException
     */
    public function getGarageByClass(): array
    {
//        return $this->tagAware->get('garage_by_class', function (ItemInterface $item) {
//            /** Durée de vie en secondes (ex. : 10 minutes) */
//            $item->expiresAfter(30); //600
//            $item->tag(['dashboard', 'garages_class']);
//
//            return $this->service->garageByClass();
//        });

        return $this->cache->get('cache.garage.stat', function (ItemInterface $item) {
            /** Durée de vie en secondes (ex. : 1 heure) */
            $item->expiresAfter(3600);

            return $this->service->garageByClass();
        });
    }

    /**
     * @throws InvalidArgumentException
     */
    public function getStatusByClass(): array
    {
//        return $this->tagAware->get('status_by_class', function (ItemInterface $item) {
//            /** Durée de vie en secondes (ex. : 10 minutes) */
//            $item->expiresAfter(30); //600
//            $item->tag(['dashboard', 'status_class']);
//
//            return $this->service->garageByClass();
//        });

        return $this->cache->get('cache.status.stat', function (ItemInterface $item) {
            /** Durée de vie en secondes (ex. : 1 heure) */
            $item->expiresAfter(3600);

            return $this->service->statusByClass();
        });
    }
}
