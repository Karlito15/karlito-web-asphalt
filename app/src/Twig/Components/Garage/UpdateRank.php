<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'GarageUpdateRank',
    template: '@App/themes/kw/components/garage/update/rank.html.twig',
)]
final class UpdateRank
{
    public FormView $formulaire;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired('formulaire')

            ### Default
            ->setDefault('formulaire', null)

            ### Types Autorisés
            ->setAllowedTypes('formulaire', FormView::class);

        return $resolver->resolve($data);
    }
}
