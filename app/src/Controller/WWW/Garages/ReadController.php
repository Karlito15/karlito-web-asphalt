<?php

declare(strict_types=1);

namespace App\Controller\WWW\Garages;

use App\Entity\GarageApp;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route(
    path: '/{_locale<%app.supported_locales%>}/garage',
    name: 'app.garage.',
    requirements: ['id' => Requirement::DIGITS, 'slug' => Requirement::ASCII_SLUG],
    options: ['expose' => false],
    methods: ['GET'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class ReadController extends AbstractGarageController
{
    #[Route(path: '/read/{id}-{slug}.html', name: 'read')]
    public function read(GarageApp $entity, Request $request): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $garage     = $this->translator->trans('text.garage');
        $current    = $this->translator->trans('text.read');
		$title      = $entity->getSettingBrand()->getName() . ' ' . $entity->getModel();
        $params     = ['id' => $entity->getId(), 'slug' => $entity->getSlug()];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $garage,    'route' => 'app.garage.index',     'params' => []],
            ['label' => $current,   'route' => 'app.garage.read',      'params' => $params],
        ];

        return $this->render('@App/themes/kw/contents/garages/read.html.twig', [
            'breadcrumb'        => $breadcrumb,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entity'            => $entity,
            'index'             => self::PATHS['index'],
            'update'            => self::PATHS['update'],
            'theme'             => 'dark',
        ]);
    }
}
