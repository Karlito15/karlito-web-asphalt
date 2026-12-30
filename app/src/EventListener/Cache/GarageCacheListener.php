<?php

declare(strict_types=1);

namespace App\EventListener\Cache;

use App\Entity\GarageApp;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Psr\Cache\InvalidArgumentException;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Contracts\Cache\TagAwareCacheInterface;

#[AsEntityListener(event: Events::postPersist, method: 'clear', entity: GarageApp::class)]
#[AsEntityListener(event: Events::postUpdate, method: 'clear', entity: GarageApp::class)]
#[AsEntityListener(event: Events::postRemove, method: 'clear', entity: GarageApp::class)]
final readonly class GarageCacheListener
{
    public function __construct(
        #[Target('cache.garage.stat')] private TagAwareCacheInterface $cache,
    ) {}

    /**
     * @throws InvalidArgumentException
     */
    public function clear(): void
    {
        $this->cache->invalidateTags(['garages']);
    }
}
