<?php

namespace App\Twig\Components\Table;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'TableDate',
    template: '@App/themes/kw/components/table/date.html.twig',
)]
final class Date
{
}
