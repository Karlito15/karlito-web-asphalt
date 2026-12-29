<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'GarageReadBlueprint',
    template: '@App/themes/kw/components/table/no-data.html.twig',
)]
final class ReadBlueprint
{
}
