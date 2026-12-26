<?php

declare(strict_types=1);

namespace App\Twig\Components\Table;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'TableIcon',
    template: '@App/themes/kw/components/table/icon.html.twig',
)]
final class Icon
{
    private string $value;

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    /**
     * @param array $data
     * @return array
     */
    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Obligatoire
            ->setRequired('value')

            ### Default
            ->setDefault('value', 'fa-solid fa-house')

            ### Types Autorisés
            ->setAllowedTypes('value', 'string')
        ;

        return $resolver->resolve($data);
    }
}
