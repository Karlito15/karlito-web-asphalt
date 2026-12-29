<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use App\Entity\GarageStatCurrent;
use App\Entity\GarageStatMax;
use App\Entity\GarageStatMin;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};


#[AsTwigComponent(
    name: 'GarageUpdateStat',
    template: '@App/themes/kw/components/garage/update/stat.html.twig',
)]
final class UpdateStat
{
    public string $icon;

    public string $title;

    public string $desc;

    public string $border;

    public GarageStatCurrent|GarageStatMax|GarageStatMin|null $entity = null;

    public ?FormView $form = null;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired([
                'icon',
                'title',
                'desc',
                'border',
                'entity',
                'form',
            ])

            ### Default
            ->setDefault('entity', null)
            ->setDefault('form', null)

            ### Types Autorisés
            ->setAllowedTypes('icon', 'string')
            ->setAllowedTypes('title', 'string')
            ->setAllowedTypes('desc', 'string')
            ->setAllowedTypes('border', 'string')
            ->setAllowedTypes('entity', [GarageStatCurrent::class, GarageStatMax::class, GarageStatMin::class, null])
            ->setAllowedTypes('form', [FormView::class, null])
        ;

        return $resolver->resolve($data);
    }

    public function getIcon(): string
    {
        return $this->icon;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDesc(): string
    {
        return $this->desc;
    }

    public function getBorder(): string
    {
        return $this->border;
    }

    public function getPercent(): float
    {
//        $pourcentage = ($this->formMin->vars['value'] / $this->formMax->vars['value']) * 100;
        $pourcentage = 0;
        return round($pourcentage, 0);
    }
}
