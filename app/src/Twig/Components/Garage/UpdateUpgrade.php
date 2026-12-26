<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use App\Entity\GarageApp;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'GarageUpdateUpgrade',
    template: '@App/themes/kw/components/garage/update/upgrade.html.twig',
)]
final class UpdateUpgrade
{
    public string $title = '';

    public int|string $target = 100;

    public int|string $value = 0;

    public GarageApp $entity;

    public FormView $formulaire;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired(['title', 'target', 'value', 'entity', 'formulaire'])

            ### Default
            ->setDefault('title', '')
            ->setDefault('target', 99)
            ->setDefault('value', 0)
            ->setDefault('formulaire', null)

            ### Types Autorisés
            ->setAllowedTypes('title', ['null', 'string'])
            ->setAllowedTypes('target', ['int', 'string'])
            ->setAllowedTypes('value', ['int', 'string'])
            ->setAllowedTypes('entity', GarageApp::class)
            ->setAllowedTypes('formulaire', FormView::class)
        ;

        return $resolver->resolve($data);
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getTarget(): int
    {
        return (int) $this->target;
    }

    public function getValue(): int
    {
        return (int) $this->value;
    }

    /**
     * Calcule le pourcentage de progression pour le niveau
     *
     * @return float
     */
    public function getPercent(): float
    {
        if ($this->getTarget() === 0) {
            return 0;
        }

        $pourcentage = ($this->getValue() / $this->getTarget()) * 100;
        return round($pourcentage, 0);
    }
}
