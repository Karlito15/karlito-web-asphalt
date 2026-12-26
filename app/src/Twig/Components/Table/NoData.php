<?php

declare(strict_types=1);

namespace App\Twig\Components\Table;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'TableNoData',
    template: '@App/themes/kw/components/table/no-data.html.twig',
)]
final class NoData
{
    private int $value = 6;

    /**
     * Retourne le nombre de colonnes
     * @return int
     */
    public function getValue(): int
    {
        return $this->value;
    }

    public function setValue(int $value): void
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
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired('value')

            ### Default
            ->setDefault('value', 4)

            ### Types Autorisés
            ->setAllowedTypes('value', 'integer')

        ;

        return $resolver->resolve($data) + $data;
    }
}
