<?php

namespace App\Twig\Components\Dashboard;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'DashboardJoker',
    template: '@App/themes/kw/components/table/no-data.html.twig',
)]
final class Joker
{
}
