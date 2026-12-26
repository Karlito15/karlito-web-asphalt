<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'GarageUpdateProgress',
    template: '@App/themes/kw/components/garage/update/progress.html.twig',
)]
final class UpdateProgress
{
    public bool $value;

    public string $label;

//    public string $icon;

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
//                'icon',
            ])

            ### Default
            ->setDefault('value', false)
//            ->setDefault('icon', 'fa-house')

            ### Types Autorisés
            ->setAllowedTypes('value', 'bool')
            ->setAllowedTypes('label', 'string')
//            ->setAllowedTypes('icon', 'string')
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

//    public function getIcon(): string
//    {
//        return $this->icon;
//    }
}
