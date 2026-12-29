<?php

declare(strict_types=1);

namespace App\Controller\WWW\Races;

use App\Entity\RaceTrack;
use App\Form\Races\TrackType;
use App\Repository\RaceTrackRepository;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route(
    path: '/{_locale<%app.supported_locales%>}/admin/races/track',
    name: 'back.races.track.',
    options: ['expose' => false],
    methods: ['GET'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class TrackController extends AbstractController
{
    const array PATHS = [
        'index'  => 'back.races.track.index',
        'create' => 'back.races.track.create',
        'read'   => 'back.races.track.read',
        'update' => 'back.races.track.update',
        'delete' => 'back.races.track.delete',
    ];

    public function __construct(
        readonly EntityManagerInterface $manager,
        readonly RaceTrackRepository $repository,
        readonly TranslatorInterface $translator
    )
    {}

    #[Route(path: '/index.html', name: 'index')]
    public function index(Request $request): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.race') . ' ' . $this->translator->trans('text.track');
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $title,     'route' => self::PATHS['index'],    'params' => []],
        ];

        ### Render
        return $this->render('@App/themes/kw/contents/races/track/index.html.twig', [
            'breadcrumb'        => $breadcrumb,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entities'          => $this->repository->findAll(),
            'create'            => self::PATHS['create'],
            'theme'             => 'dark',
        ]);
    }

    #[Route(path: '/create.html', name: 'create', methods: ['GET', 'POST'])]
    public function create(Request $request): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $index      = $this->translator->trans('text.race') . ' ' . $this->translator->trans('text.track');
        $title      = $this->translator->trans('btn.create') . ' ' . $this->translator->trans('text.track');
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',       'params' => []],
            ['label' => $index,     'route' => self::PATHS['index'],  'params' => []],
            ['label' => $title,     'route' => self::PATHS['create'], 'params' => []],
        ];

        ### Création du formulaire
        $entity = new RaceTrack();
        $form = $this->createForm(TrackType::class, $entity)->handleRequest($request);

        ### Vérification des données du formulaire
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->manager->persist($entity);
                $this->manager->flush();

                ### Flash Message
                $this->addFlash(
                    type: 'success',
                    message: sprintf($this->translator->trans('notification.created'), $this->getItem($entity))
                );
            } catch (RuntimeException $e) {
                throw new RuntimeException($e->getMessage(), $e->getCode(), $e);
            }

            ### Redirection
            return $this->returnToIndex();
        }

        return $this->render('@App/themes/kw/contents/pages/back-office-form.html.twig', [
            'breadcrumb'        => $breadcrumb,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entity'            => $entity,
            'form'              => $form,
            'index'             => self::PATHS['index'],
            'theme'             => 'dark',
        ]);
    }

    #[Route(path: '/read/{id}.html', name: 'read', requirements: ['id' => Requirement::DIGITS])]
    public function read(RaceTrack $entity, Request $request): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $index      = $this->translator->trans('text.race') . ' ' . $this->translator->trans('text.track');
        $title      = $this->getItem($entity);
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $index,     'route' => self::PATHS['index'],    'params' => []],
            ['label' => $title,     'route' => self::PATHS['read'],     'params' => ['id' => $entity->getId()]],
        ];

        ### Render
        return $this->render('@App/themes/kw/contents/races/track/read.html.twig', [
            'breadcrumb'        => $breadcrumb,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entity'            => $entity,
            'theme'             => 'dark',
        ]);
    }

    #[Route(path: '/update/{id}.html', name: 'update', requirements: ['id' => Requirement::DIGITS], methods: ['GET', 'POST'])]
    public function update(RaceTrack $entity, Request $request): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $index      = $this->translator->trans('text.race') . ' ' . $this->translator->trans('text.track');
        $title      = $this->getItem($entity);
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $index,     'route' => self::PATHS['index'],    'params' => []],
            ['label' => $title,     'route' => self::PATHS['update'],   'params' => ['id' => $entity->getId()]],
        ];

        ### Création du formulaire
        $form = $this->createForm(TrackType::class, $entity)->handleRequest($request);

        ### Vérification des données du formulaire
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->manager->flush();

                ### Flash Message
                $this->addFlash(
                    type: 'success',
                    message: sprintf($this->translator->trans('notification.updated'), $this->getItem($entity))
                );
            } catch (RuntimeException $e) {
                throw new RuntimeException($e->getMessage(), $e->getCode(), $e);
            }

            ### Redirection
            return $this->returnToIndex();
        }

        return $this->render('@App/themes/kw/contents/pages/back-office-form.html.twig', [
            'breadcrumb'        => $breadcrumb,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entity'            => $entity,
            'form'              => $form,
            'index'             => self::PATHS['index'],
            'delete'            => self::PATHS['delete'],
            'theme'             => 'dark',
        ]);
    }

    #[Route(path: '/delete/{id}.html', name: 'delete', requirements: ['id' => Requirement::DIGITS], methods: ['POST'])]
    public function delete(RaceTrack $entity, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete'.$entity->getId(), $request->getPayload()->getString('_token'))) {
            $this->manager->remove($entity);
            $this->manager->flush();

            ### Flash Message
                $this->addFlash(
                    type: 'danger',
                    message: sprintf($this->translator->trans('notification.deleted'), $this->getItem($entity))
                );
        }

        ### Redirection
        return $this->returnToIndex();
    }

    /**
     * @return RedirectResponse
     */
    private function returnToIndex(): RedirectResponse
    {
        return $this->redirectToRoute('back.races.track.index', [], Response::HTTP_SEE_OTHER);
    }

    /**
     * @param RaceTrack $entity
     * @return string
     */
    private function getItem(RaceTrack $entity): string
    {
        return $entity->getNameEnglish();
    }
}
