<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Symfony\UX\TwigComponent\Attribute\PreMount;

#[AsTwigComponent(
    name: 'GarageUpdateProgress',
    template: '@App/themes/kw/components/garage/update/progress.html.twig',
)]
final class UpdateProgress
{
    public bool $value;

    public string $label;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired([
                'value',
                'label',
            ])

            ### Default
            ->setDefault('value', false)

            ### Types Autorisés
            ->setAllowedTypes('value', 'bool')
            ->setAllowedTypes('label', 'string')
        ;

        return $resolver->resolve($data);
    }

    public function isValue(): bool
    {
        return $this->value;
    }

    public function getLabel(): string
    {
        return $this->label;
    }
}
