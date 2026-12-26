<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'GarageFilterClass',
    template: '@App/themes/kw/components/garage/filter-class.html.twig',
)]
final class FilterClass
{
    private const LETTERS = ['S', 'A', 'B', 'C', 'D'];

    public string $path   = 'javascript:void(0);';

    public string $letter = 'S';

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired(['path', 'letter'])

            ### Default
            ->setDefault('letter', 'S')

            ### Types Autorisés
            ->setAllowedTypes('path', 'string')
            ->setAllowedTypes('letter', 'string')

            ### Valeurs Autorisées
            ->setAllowedValues('letter', self::LETTERS);
        ;

        return $resolver->resolve($data);
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getLetter(): string
    {
        return $this->letter;
    }

    public function getList(): array
    {
        return self::LETTERS;
    }
}
