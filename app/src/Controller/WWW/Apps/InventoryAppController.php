<?php

declare(strict_types=1);

namespace App\Controller\WWW\Apps;

use App\Entity\InventoryApp;
use App\Form\Apps\InventoryAppType;
use App\Repository\InventoryAppRepository;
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
    path: '/{_locale<%app.supported_locales%>}/inventories',
    name: 'app.inventories.',
    options: ['expose' => false],
    methods: ['GET'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class InventoryAppController extends AbstractController
{
    const array PATHS = [
        'index'  => 'app.inventories.index',
        'create' => 'app.inventories.create',
        'read'   => 'app.inventories.read',
        'update' => 'app.inventories.update',
        'delete' => 'app.inventories.delete',
    ];

    public function __construct(
        readonly EntityManagerInterface $manager,
        readonly InventoryAppRepository $repository,
        readonly TranslatorInterface $translator
    )
    {}

    #[Route(path: '/index.html', name: 'index')]
    public function index(Request $request): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $title      = $this->translator->trans('text.inventory');
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $title,     'route' => self::PATHS['index'],    'params' => []],
        ];

        ### Render
        return $this->render('@App/themes/kw/contents/inventories/index.html.twig', [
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
        $index      = $this->translator->trans('text.inventory');
        $title      = $this->translator->trans('btn.create') . ' ' . $this->translator->trans('text.inventory');
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',       'params' => []],
            ['label' => $index,     'route' => self::PATHS['index'],  'params' => []],
            ['label' => $title,     'route' => self::PATHS['create'], 'params' => []],
        ];

        ### Création du formulaire
        $entity = new InventoryApp();
        $form = $this->createForm(InventoryAppType::class, $entity)->handleRequest($request);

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
    public function read(InventoryApp $entity, Request $request): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $index      = $this->translator->trans('text.inventory');
        $title      = $this->getItem($entity);
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $index,     'route' => self::PATHS['index'],    'params' => []],
            ['label' => $title,     'route' => self::PATHS['read'],     'params' => ['id' => $entity->getId()]],
        ];

        ### Render
        return $this->render('@App/themes/kw/contents/inventories/read.html.twig', [
            'breadcrumb'        => $breadcrumb,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entity'            => $entity,
            'theme'             => 'dark',
        ]);
    }

    #[Route(path: '/update/{id}.html', name: 'update', requirements: ['id' => Requirement::DIGITS], methods: ['GET', 'POST'])]
    public function update(InventoryApp $entity, Request $request): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $index      = $this->translator->trans('text.inventory');
        $title      = $this->getItem($entity);
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $index,     'route' => self::PATHS['index'],    'params' => []],
            ['label' => $title,     'route' => self::PATHS['update'],   'params' => ['id' => $entity->getId()]],
        ];

        ### Création du formulaire
        $form = $this->createForm(InventoryAppType::class, $entity)->handleRequest($request);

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
    public function delete(InventoryApp $entity, Request $request): Response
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
        return $this->redirectToRoute('app.inventories.index', [], Response::HTTP_SEE_OTHER);
    }

    /**
     * @param InventoryApp $entity
     * @return string
     */
    private function getItem(InventoryApp $entity): string
    {
        return $entity->getCategory() . ' ' . $entity->getValue();
    }
}
