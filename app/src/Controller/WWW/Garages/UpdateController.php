<?php

declare(strict_types=1);

namespace App\Controller\WWW\Garages;

use App\Entity\GarageApp;
use App\Event\GarageAppEvent;
use App\Event\GarageProgressEvent;
use App\Event\GarageStatusEvent;
use App\Event\SettingBrandEvent;
use App\Form\Garages\UpdateType;
use App\Repository\GarageProgressRepository;
use RuntimeException;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route(
    path: '/{_locale<%app.supported_locales%>}/garage',
    name: 'app.garage.',
    requirements: ['id' => Requirement::DIGITS, 'slug' => Requirement::ASCII_SLUG],
    options: ['expose' => false],
    methods: ['GET', 'POST'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class UpdateController extends AbstractGarageController
{
    #[Route(path: '/update/{id}-{slug}.html', name: 'update')]
    public function update(
        EventDispatcherInterface $dispatcher,
        GarageApp $entity,
        Request $request,
        GarageProgressRepository $repository,
    ): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $garage     = $this->translator->trans('text.garage');
        $current    = $this->translator->trans('text.update');
        $title      = $entity->getSettingBrand()->getName() . ' ' . $entity->getModel();
        $errors     = [];
        $params     = ['id' => $entity->getId(), 'slug' => $entity->getSlug()];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index', 'params' => []],
            ['label' => $garage,    'route' => 'app.garage.index',    'params' => []],
            ['label' => $current,   'route' => 'app.garage.update',   'params' => $params],
        ];

        ### Création du Formulaire
        $form = $this->createForm(UpdateType::class, $entity)->handleRequest($request);

        ### Vérification des données du formulaire
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                ### Events
                // Blueprint, FullBlueprint, Evo, IsToGold, Upgrade, Import, FullUpgrade, FullImport
                $dispatcher->dispatch(new GarageProgressEvent($entity));
                // Gold, Unblock
                $dispatcher->dispatch(new GarageStatusEvent($entity));
                // Level
                $dispatcher->dispatch(new GarageAppEvent($entity));
                // Amount
//                $dispatcher->dispatch(new GarageBalanceEvent($entity));
                // Number
                $dispatcher->dispatch(new SettingBrandEvent($entity, $entity->getSettingBrand()));
                // $dispatcher->dispatch(new StatisticalEvent());

                ### Doctrine
                $this->manager->flush();

                ### Flash Message
                $alert = ['type' => 'success', 'message' => sprintf($this->translator->trans('notification.updated'), $title)];

                ### Flash Message
                $this->addFlash(type: $alert['type'], message: $alert['message']);

                ### Redirection
                return $this->returnRoute(self::PATHS['update'], $params);
            } catch (RuntimeException $e) {
                throw new RuntimeException("Le formulaire du garage n'est pas valide : " . $e->getMessage());
            }
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            ### Flash Message
            $alert = ['type' => 'error', 'message' => $this->translator->trans('notification.error')];

            ### Flash Message
            $this->addFlash(type: $alert['type'], message: $alert['message']);

            $errors = $form->getErrors();
        }

        return $this->render('@App/themes/kw/contents/garages/update.html.twig', [
            'breadcrumb'        => $breadcrumb,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entity'            => $entity,
            'form'              => $form,
            'errors'            => $errors,
            'infos'             => self::getCarInformation($entity, $repository),
            'index'             => self::PATHS['index'],
            'create'            => self::PATHS['create'],
            'delete'            => self::PATHS['delete'],
            'theme'             => 'dark',
        ]);
    }
}
