<?php

declare(strict_types=1);

namespace App\Controller\WWW\Garages;

use App\Entity\GarageApp;
use App\Repository\GarageAppRepository;
use App\Repository\GarageProgressRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Translation\TranslatorInterface;

abstract class AbstractGarageController extends AbstractController
{
    const array PATHS = [
        'index'  => 'app.garage.index',
        'create' => 'app.garage.create',
        'read'   => 'app.garage.read',
        'update' => 'app.garage.update',
        'delete' => 'app.garage.delete',
    ];

    public function __construct(
        readonly EntityManagerInterface $manager,
        readonly GarageAppRepository $repository,
        readonly TranslatorInterface $translator
    )
    {}

    /**
     * Redirige l'URL vers la page choisie
     *
     * @param string $route
     * @param array $params
     * @return RedirectResponse
     */
    protected function returnRoute(string $route, array $params = []): RedirectResponse
    {
        return $this->redirectToRoute(route: $route, parameters: $params, status: Response::HTTP_SEE_OTHER);
    }

    /**
     * Retourne les informations utiles pour la fiche de la voiture
     *
     * @param GarageApp $entity
     * @param GarageProgressRepository $repository
     * @return array
     */
    protected static function getCarInformation(GarageApp $entity, GarageProgressRepository $repository): array
    {
        return match ($entity->getStars())
        {
            3 => [
                'starCurrent'   => $repository->getLastStar($entity->getId())['last_star'],
                'starMax'       => $entity->getStars(),
                'level'         => (int) $entity->getPatternUpgrade()->getStar3()['level'],
                'epic'          => ((int) $entity->getPatternUpgrade()->getStar3()['epic']['speed'] * 4),
                'rank'          => $entity->getRank()->getStar3(),
                'commons'   => [
                    'speed'        => $entity->getPatternUpgrade()->getStar3()['common']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar3()['common']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar3()['common']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar3()['common']['nitro'],
                ],
                'rares'     => [
                    'speed'        => $entity->getPatternUpgrade()->getStar3()['rare']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar3()['rare']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar3()['rare']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar3()['rare']['nitro'],
                ],
                'epics'     => [
                    'speed'        => $entity->getPatternUpgrade()->getStar3()['epic']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar3()['epic']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar3()['epic']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar3()['epic']['nitro'],
                ],
            ],
            4 => [
                'starCurrent'   => $repository->getLastStar($entity->getId())['last_star'],
                'starMax'       => $entity->getStars(),
                'level'         => (int) $entity->getPatternUpgrade()->getStar4()['level'],
                'epic'          => ((int) $entity->getPatternUpgrade()->getStar4()['epic']['speed'] * 4),
                'rank'          => $entity->getRank()->getStar4(),
                'commons'   => [
                    'speed'        => $entity->getPatternUpgrade()->getStar4()['common']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar4()['common']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar4()['common']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar4()['common']['nitro'],
                ],
                'rares'     => [
                    'speed'        => $entity->getPatternUpgrade()->getStar4()['rare']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar4()['rare']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar4()['rare']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar4()['rare']['nitro'],
                ],
                'epics'     => [
                    'speed'        => $entity->getPatternUpgrade()->getStar4()['epic']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar4()['epic']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar4()['epic']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar4()['epic']['nitro'],
                ],
            ],
            5 => [
                'starCurrent'   => $repository->getLastStar($entity->getId())['last_star'],
                'starMax'       => $entity->getStars(),
                'level'         => (int) $entity->getPatternUpgrade()->getStar5()['level'],
                'epic'          => ((int) $entity->getPatternUpgrade()->getStar5()['epic']['speed'] * 4),
                'rank'          => $entity->getRank()->getStar5(),
                'commons'   => [
                    'speed'        => $entity->getPatternUpgrade()->getStar5()['common']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar5()['common']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar5()['common']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar5()['common']['nitro'],
                ],
                'rares'     => [
                    'speed'        => $entity->getPatternUpgrade()->getStar5()['rare']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar5()['rare']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar5()['rare']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar5()['rare']['nitro'],
                ],
                'epics'     => [
                    'speed'        => $entity->getPatternUpgrade()->getStar5()['epic']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar5()['epic']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar5()['epic']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar5()['epic']['nitro'],
                ],
            ],
            6 => [
                'starCurrent'   => $repository->getLastStar($entity->getId())['last_star'],
                'starMax'       => $entity->getStars(),
                'level'         => (int) $entity->getPatternUpgrade()->getStar6()['level'],
                'epic'          => ((int) $entity->getPatternUpgrade()->getStar6()['epic']['speed'] * 4),
                'rank'          => $entity->getRank()->getStar6(),
                'commons'   => [
                    'speed'        => $entity->getPatternUpgrade()->getStar6()['common']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar6()['common']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar6()['common']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar6()['common']['nitro'],
                ],
                'rares'     => [
                    'speed'        => $entity->getPatternUpgrade()->getStar6()['rare']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar6()['rare']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar6()['rare']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar6()['rare']['nitro'],
                ],
                'epics'     => [
                    'speed'        => $entity->getPatternUpgrade()->getStar6()['epic']['speed'],
                    'acceleration' => $entity->getPatternUpgrade()->getStar6()['epic']['acceleration'],
                    'handling'     => $entity->getPatternUpgrade()->getStar6()['epic']['handling'],
                    'nitro'        => $entity->getPatternUpgrade()->getStar6()['epic']['nitro'],
                ],
            ],
        };
    }
}
