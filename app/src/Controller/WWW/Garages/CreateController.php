<?php

declare(strict_types=1);

namespace App\Controller\WWW\Garages;

use App\Entity\GarageApp;
use App\Entity\GarageBalanceAmount;
use App\Entity\GarageBalanceDue;
use App\Entity\GarageBalancePaid;
use App\Entity\GarageBlueprint;
use App\Entity\GarageGauntletRate;
use App\Entity\GarageProgress;
use App\Entity\GarageRank;
use App\Entity\GarageStatCurrent;
use App\Entity\GarageStatMax;
use App\Entity\GarageStatMin;
use App\Entity\GarageStatus;
use App\Entity\GarageUpgrade;
use App\Entity\PatternBlueprint;
use App\Entity\PatternCost;
use App\Entity\PatternUpgrade;
use App\Event\SettingBrandEvent;
use App\Form\Garages\CreateType;
use Psr\EventDispatcher\EventDispatcherInterface;
use RuntimeException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: '/{_locale<%app.supported_locales%>}/garage',
    name: 'app.garage.',
    options: ['expose' => false],
    methods: ['GET', 'POST'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class CreateController extends AbstractGarageController
{
    #[Route(path: '/create.html', name: 'create')]
    public function create(
        EventDispatcherInterface $dispatcher,
        Request $request,
    ): Response
    {
        ### Variables
        $dashboard  = $this->translator->trans('text.dashboard');
        $garage     = $this->translator->trans('text.garage');
        $title      = $this->translator->trans('text.garage.create');
        $errors     = [];
        $breadcrumb = [
            ['label' => $dashboard, 'route' => 'app.dashboard.index',   'params' => []],
            ['label' => $garage,    'route' => 'app.garage.index',      'params' => []],
            ['label' => $title,     'route' => 'app.garage.create',     'params' => []],
        ];

        ### Création du formulaire
        $entity = new GarageApp();
        $form   = $this->createForm(CreateType::class, $entity)->handleRequest($request);

        ### Vérification des données du formulaire
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                ### Get Brand
                $brand = $entity->getSettingBrand()->getName();

                ### Create Garage
                $this->createGarageFromScratch($entity);

                ### Flash Message
                $alert = ['type' => 'success', 'message' => sprintf($this->translator->trans('notification.created'), $brand . ' ' . $entity->getModel())];

                ### Events
                $dispatcher->dispatch(new SettingBrandEvent($entity, $entity->getSettingBrand())); // Number
            } catch (RuntimeException $e) {
                ### Flash Message
                $alert = ['type' => 'error', 'message' => $this->translator->trans('notification.error')];
                throw new RuntimeException($e->getMessage(), $e->getCode(), $e);
            }

            ### Flash Message
            $this->addFlash(type: $alert['type'], message: $alert['message']);

            ### Redirection
            return $this->returnRoute(self::PATHS['index']);
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            ### Flash Message
            $alert = ['type' => 'error', 'message' => $this->translator->trans('notification.error')];

            ### Flash Message
            $this->addFlash(type: $alert['type'], message: $alert['message']);

            $errors = $form->getErrors();
        }

        return $this->render('@App/themes/kw/contents/garages/create.html.twig', [
            'breadcrumb'        => $breadcrumb,
            'controller_name'   => $title,
            'current_page'      => $request->attributes->get('_route'),
            'entity'            => $entity,
            'game_update_last'  => $this->manager->getRepository(GarageApp::class)->getLastUpdate(),
            'form'              => $form,
            'errors'            => $errors,
            'index'             => self::PATHS['index'],
            'theme'             => 'dark',
        ]);
    }

    /** PRIVATE METHODS */

    /**
     * Ajoute à l'entité GarageApp les relations obligatoires
     *
     * @param GarageApp $entity
     * @return void
     */
    private function createGarageFromScratch(GarageApp $entity): void
    {
        ### Create Entity
        $entity->setOrderCar(200);
        $entity->setOrderStat(200);
        $entity->setLevel(0);
        $entity->setEpic(0);
        $entity->setEvo(0);
        $entity->setUuid();
        $entity->setStatus(new GarageStatus());
        $entity->setAmount(new GarageBalanceAmount());
        $entity->setDue(new GarageBalanceDue());
        $entity->setPaid(new GarageBalancePaid());
        $entity->setBlueprint(new GarageBlueprint());
        $entity->setGauntletRate(new GarageGauntletRate());
        $entity->setProgress(new GarageProgress());
        $entity->setRank(new GarageRank());
        $entity->setStatCurrent(new GarageStatCurrent());
        $entity->setStatMax(new GarageStatMax());
        $entity->setStatMin(new GarageStatMin());
        $entity->setUpgrade(new GarageUpgrade());
        $entity->setPatternBlueprint($this->manager->getRepository(PatternBlueprint::class)->findOneBy(['slug' => '00-00-00-00-00-00|000']));
        $entity->setPatternCost($this->manager->getRepository(PatternCost::class)->findOneBy(['slug' => '0-0-0000000']));
        $entity->setPatternUpgrade($this->manager->getRepository(PatternUpgrade::class)->findOneBy(['slug' => '0-0-00000000']));

        ### Doctrine
        $this->manager->persist($entity);
        $this->manager->flush();
    }
}
