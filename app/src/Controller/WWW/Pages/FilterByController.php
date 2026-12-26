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
    path: '/{_locale<%app.supported_locales%>}/garage/filter-by',
    name: 'app.page.filter.by.',
    options: ['expose' => false],
    methods: ['GET'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class FilterByController extends AbstractBaseController
{
    const array PATHS = [
        'index'  => 'app.garage.index',
        'create' => 'app.garage.create',
    ];

    public function __construct(
        readonly TranslatorInterface $translator,
    )
    {}

    /** STATUS */

    #[Route(path: '/need-key/class-{letter}.html', name: 'need-key', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function needKey(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.key');
        $query      = [
            'status.isNeedKey'  => false,
            'g.class'           => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',       'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.need-key',  'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'      => self::breadcrumb($breadcrumb),
            'controller_name' => $title,
            'current_page'    => $request->attributes->get('_route'),
            'entities'        => $repository->getGaragePageFilter($query),
            'index'           => self::PATHS['index'],
            'create'          => self::PATHS['create'],
            'theme'           => 'dark',
        ]);
    }

    #[Route(path: '/block/class-{letter}.html', name: 'block', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function block(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.block');
        $query      = [
            'status.isUnblock'  => false,
            'g.class'           => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.block', 'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'      => self::breadcrumb($breadcrumb),
            'controller_name' => $title,
            'current_page'    => $request->attributes->get('_route'),
            'entities'        => $repository->getGaragePageFilter($query),
            'index'           => self::PATHS['index'],
            'create'          => self::PATHS['create'],
            'theme'           => 'dark',
        ]);
    }

    #[Route(path: '/unblock/class-{letter}.html', name: 'unblock', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function unblock(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.unblock');
        $query      = [
            'status.isUnblock'  => true,
            'g.class'           => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',       'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.unblock',   'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'      => self::breadcrumb($breadcrumb),
            'controller_name' => $title,
            'current_page'    => $request->attributes->get('_route'),
            'entities'        => $repository->getGaragePageFilter($query),
            'index'           => self::PATHS['index'],
            'create'          => self::PATHS['create'],
            'theme'           => 'dark',
        ]);
    }

    #[Route(path: '/gold/class-{letter}.html', name: 'gold', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function gold(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.gold');
        $query      = [
            'status.isGold' => true,
            'g.class'       => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.gold',  'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'      => self::breadcrumb($breadcrumb),
            'controller_name' => $title,
            'current_page'    => $request->attributes->get('_route'),
            'entities'        => $repository->getGaragePageFilter($query),
            'index'           => self::PATHS['index'],
            'create'          => self::PATHS['create'],
            'theme'           => 'dark',
        ]);
    }

    #[Route(path: '/to-upgrade/class-{letter}.html', name: 'to-upgrade', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function toUpgrade(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.to.upgrade');
        $query      = [
            'status.isToUpgrade'    => true,
            'g.class'               => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',           'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.to-upgrade',    'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'      => self::breadcrumb($breadcrumb),
            'controller_name' => $title,
            'current_page'    => $request->attributes->get('_route'),
            'entities'        => $repository->getGaragePageFilter($query),
            'index'           => self::PATHS['index'],
            'create'          => self::PATHS['create'],
            'theme'           => 'dark',
        ]);
    }

    #[Route(path: '/evo/class-{letter}.html', name: 'evo', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function evo(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.evo');
        $query      = [
            'status.isEvo'  => true,
            'g.class'       => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.evo',   'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'      => self::breadcrumb($breadcrumb),
            'controller_name' => $title,
            'current_page'    => $request->attributes->get('_route'),
            'entities'        => $repository->getGaragePageFilter($query),
            'index'           => self::PATHS['index'],
            'create'          => self::PATHS['create'],
            'theme'           => 'dark',
        ]);
    }

    #[Route(path: '/event-class-{letter}.html', name: 'event-class', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function event(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.event.class');
        $query      = [
            'status.isEventClass'   => true,
            'g.class'               => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',           'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.event-class',   'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'      => self::breadcrumb($breadcrumb),
            'controller_name' => $title,
            'current_page'    => $request->attributes->get('_route'),
            'entities'        => $repository->getGaragePageFilter($query),
            'index'           => self::PATHS['index'],
            'create'          => self::PATHS['create'],
            'theme'           => 'dark',
        ]);
    }

    #[Route(path: '/archived/class-{letter}.html', name: 'archived', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function archived(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.archived');
        $query      = [
            'status.isArchived' => true,
            'g.class'           => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',       'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.archived',  'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'      => self::breadcrumb($breadcrumb),
            'controller_name' => $title,
            'current_page'    => $request->attributes->get('_route'),
            'entities'        => $repository->getGaragePageFilter($query),
            'index'           => self::PATHS['index'],
            'create'          => self::PATHS['create'],
            'theme'           => 'dark',
        ]);
    }

    /** PROGRESS */

    #[Route(path: '/to-install-upgrade/class-{letter}.html', name: 'to.install.upgrade', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function toInstallUpgrade(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.to.install.upgrade');
        $query      = [
            'progress.isToInstallUpgrade'   => true,
            'g.class'                       => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',                   'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.to.install.upgrade',    'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'        => self::breadcrumb($breadcrumb),
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entities'          => $repository->getGaragePageFilter($query),
            'index'             => self::PATHS['index'],
            'create'            => self::PATHS['create'],
            'theme'             => 'dark',
        ]);
    }

    #[Route(path: '/to-install-import/class-{letter}.html', name: 'to.install.import', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function toInstallImport(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.to.install.import');
        $query      = [
            'progress.isToInstallImport'    => true,
            'g.class'                       => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',                   'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.to.install.import',     'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'        => self::breadcrumb($breadcrumb),
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entities'          => $repository->getGaragePageFilter($query),
            'index'             => self::PATHS['index'],
            'create'            => self::PATHS['create'],
            'theme'             => 'dark',
        ]);
    }

    #[Route(path: '/full-blueprint/class-{letter}.html', name: 'full.blueprint', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function fullBlueprint(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.full.blueprint');
        $query      = [
            'progress.isFullBlueprint'  => true,
            'g.class'                   => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',               'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.full.blueprint',    'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'        => self::breadcrumb($breadcrumb),
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entities'          => $repository->getGaragePageFilter($query),
            'index'             => self::PATHS['index'],
            'create'            => self::PATHS['create'],
            'theme'             => 'dark',
        ]);
    }

    #[Route(path: '/full-upgrade/class-{letter}.html', name: 'full.upgrade', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function fullUpgrade(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.full.upgrade');
        $query      = [
            'progress.isFullUpgrade' => true,
            'g.class'                => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',           'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.full.upgrade',  'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'        => self::breadcrumb($breadcrumb),
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entities'          => $repository->getGaragePageFilter($query),
            'index'             => self::PATHS['index'],
            'create'            => self::PATHS['create'],
            'theme'             => 'dark',
        ]);
    }

    #[Route(path: '/to-gold/class-{letter}.html', name: 'to.gold', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function toGold(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.to.gold');
        $query      = [
            'progress.isToGold' => true,
            'g.class'           => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',       'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.to.gold',   'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'        => self::breadcrumb($breadcrumb),
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entities'          => $repository->getGaragePageFilter($query),
            'index'             => self::PATHS['index'],
            'create'            => self::PATHS['create'],
            'theme'             => 'dark',
        ]);
    }

    #[Route(path: '/full-evo/class-{letter}.html', name: 'full.evo', requirements: ['letter' => Requirement::ASCII_SLUG])]
    public function fullEvo(Request $request, GarageAppRepository $repository): Response
    {
        ### Variables
        $letter     = self::Letter($request->attributes->get('letter'));
        $match      = self::ControlLetter($letter);
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.filter') . ' by ' . $this->translator->trans('text.full.evo');
        $query      = [
            'progress.isFullEvo'    => true,
            'g.class'               => $letter,
        ];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',       'params' => ['letter' => $letter]],
            ['label' => $title,     'route' => 'app.page.filter.full.evo',   'params' => ['letter' => $letter]],
        ];

        ### Letter Not Match
        $this->return404($match);

        return $this->render('@App/themes/kw/contents/garages/index.html.twig', [
            'breadcrumb'        => self::breadcrumb($breadcrumb),
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entities'          => $repository->getGaragePageFilter($query),
            'index'             => self::PATHS['index'],
            'create'            => self::PATHS['create'],
            'theme'             => 'dark',
        ]);
    }
}
