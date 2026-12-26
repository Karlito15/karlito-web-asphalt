<?php

declare(strict_types=1);

namespace App\Controller\WWW\Garages;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: '/{_locale<%app.supported_locales%>}/garage',
    name: 'app.garage.',
    options: ['expose' => false],
    methods: ['GET'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class AppController extends AbstractGarageController
{
    #[Route(path: '/index.html', name: 'index')]
    public function index(Request $request): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.all') . ' ' . $this->translator->trans('text.garage');
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $title,     'route' => null,                    'params' => []],
        ];

        ### Render
        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'        => $breadcrumb,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
//            'entities'          => $this->repository->findAll(),
            'entities'          => $this->repository->findList(),
            'create'            => self::PATHS['create'],
            'read'              => self::PATHS['read'],
            'update'            => self::PATHS['update'],
            'theme'             => 'dark',
        ]);
    }
}
