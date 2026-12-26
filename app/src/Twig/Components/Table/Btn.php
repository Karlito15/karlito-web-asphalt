<?php

namespace App\Twig\Components\Table;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'TableBtn',
    template: '@App/themes/kw/components/table/btn.html.twig',
)]
final class Btn
{
}
