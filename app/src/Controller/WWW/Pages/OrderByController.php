<?php

declare(strict_types=1);

namespace App\Controller\WWW\Pages;

use App\Infrastructure\Abstract\Controller\AbstractBaseController;
use App\Repository\GarageAppRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route(
    path: '/{_locale<%app.supported_locales%>}/garage/order-by',
    name: 'app.page.order.by.',
    options: ['expose' => false],
    methods: ['GET'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class OrderByController extends AbstractBaseController
{
    const array PATHS = [
        'index'  => 'app.garage.index',
        'create' => 'app.garage.create',
    ];

    public function __construct(
        readonly TranslatorInterface $translator,
    )
    {}

    #[Route(path: '/class/class-{letter}.html', name: 'class', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function class(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.order') . ' by ' . $this->translator->trans('text.class');
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.order.class',  'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
         $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'      => $breadcrumb,
            'controller_name' => $title,
            'current_page'    => $request->attributes->get('_route'),
            'entities'        => $repository->getGaragePageOrder(['settingClass.value' => $letter], ['g.carOrder' => 'ASC']),
            'index'           => self::PATHS['index'],
            'create'          => self::PATHS['create'],
            'theme'           => 'dark',
        ]);
    }

    #[Route(path: '/stat/class-{letter}.html', name: 'stat', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function stat(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.order') . ' by ' . $this->translator->trans('text.stat');
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index', 'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.order.stat', 'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'      => $breadcrumb,
            'controller_name' => $title,
            'current_page'    => $request->attributes->get('_route'),
            'entities'        => $repository->getGaragePageOrder(['settingClass.value' => $letter], ['g.statOrder' => 'ASC']),
            'index'           => self::PATHS['index'],
            'create'          => self::PATHS['create'],
            'theme'           => 'dark',
        ]);
    }
}
