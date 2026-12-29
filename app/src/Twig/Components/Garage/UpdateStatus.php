<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use App\Entity\GarageProgress;
use App\Entity\GarageStatus;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'GarageUpdateStatus',
    template: '@App/themes/kw/components/garage/update/status.html.twig',
)]
final class UpdateStatus
{
    public GarageProgress|GarageStatus $entity;

    public FormView $formulaire;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();

        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired(['entity', 'formulaire'])

            ### Default
            ->setDefault('formulaire', null)

            ### Types Autorisés
            ->setAllowedTypes('entity', [GarageStatus::class, GarageProgress::class])
            ->setAllowedTypes('formulaire', FormView::class)
        ;

        return $resolver->resolve($data);
    }
}
