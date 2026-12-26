<?php

declare(strict_types=1);

namespace App\Controller\WWW\Search;

use App\Repository\EventAppRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route(
    path: '/{_locale<%app.supported_locales%>}/search',
    name: 'app.page.search.',
    options: ['expose' => false],
    methods: ['GET', 'POST'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class RaceController extends AbstractController
{
    #[Route(path: '/race.html', name: 'race')]
    public function index(
        Request $request,
        EventAppRepository $repository,
        TranslatorInterface $translator,
    ): Response
    {
        ### Variables
        $dashboard  = $translator->trans('text.dashboard');
        $title      = $translator->trans('text.search') . ' ' . $translator->trans('text.race');
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $title,     'route' => null,                    'params' => []],
        ];

        ### Render
        return $this->render('@App/themes/kw/contents/events/index.html.twig', [
            'breadcrumb'        => $breadcrumb,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entities'          => $repository->findAll(),
            'theme'             => 'dark',
        ]);
    }
}
