<?php

declare(strict_types=1);

namespace App\Controller\WWW;

use App\Infrastructure\Abstract\Controller\AbstractBaseController;
use App\Infrastructure\Cache\DashboardStat;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route(
    path: '/',
    name: 'app.dashboard.',
    options: ['expose' => false],
    methods: ['GET'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class DashboardController extends AbstractBaseController
{
    /** @description link to pages */
    public static array $crud = [
      'index'  => 'app.dashboard.index',
      'create' => null,
      'read'   => null,
      'update' => null,
      'delete' => null,
    ];

    /**
     * @throws InvalidArgumentException
     */
    // #[Cache(smaxage: 3600)]
    #[Route(path: '{_locale<%app.supported_locales%>}/index.php', name: 'index')]
    public function index(
        Request $request,
        TranslatorInterface $translator,
        DashboardStat $dashboardStat,
        CacheItemPoolInterface $cache,
    ): Response
    {
        ### Variables
        $dashboard  = $translator->trans('text.home');
        $title      = $translator->trans('text.dashboard');
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $title,     'route' => null,                    'params' => []],
        ];

        ### Flash
        $this->addFlash(type: 'info', message: 'This is the Web App !');

        ### Stats with Cache
        $garage = $cache->getItem('cache.garage.stat');
        if ($garage->isHit()) {
            $statGarage = $garage->get();
        } else {
            // Données non présentes dans le cache, les récupérer et les mettre en cache
            $statGarage = $dashboardStat->getGarageByClass();
            $garage->set($statGarage);
            $cache->save($garage);
        }

        $status = $cache->getItem('cache.status.stat');
        if ($status->isHit()) {
            $statStatus = $status->get();
        } else {
            // Données non présentes dans le cache, les récupérer et les mettre en cache
            $statStatus = $dashboardStat->getStatusByClass();
            $status->set($statStatus);
            $cache->save($status);
        }

        return $this->render('@App/themes/kw/contents/dashboard/index.html.twig', [
            'breadcrumb'        => self::breadcrumb($breadcrumb),
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'theme'             => 'dark',
            ### Stats
            'stat_garage'       => $statGarage,
            'stat_status'       => $statStatus,
        ]);
    }

    #[Route(path: '/', name: 'noLocale')]
    public function indexNoLocale(): Response
    {
        return $this->redirectToRoute(
            route: 'app.dashboard.index',
            parameters: ['_locale' => 'en'],
            status: Response::HTTP_PERMANENTLY_REDIRECT
        );
    }
}
