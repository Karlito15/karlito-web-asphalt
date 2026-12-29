<?php

declare(strict_types=1);

namespace App\Twig\Components\Notification;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Symfony\UX\TwigComponent\Attribute\PreMount;

#[AsTwigComponent(
    name: 'NotificationBootstrap',
    template: '@App/themes/kw/components/notification/bootstrap.html.twig',
)]
final class Bootstrap
{
    const TYPES = ['notice', 'success', 'warning', 'error'];

    public string $type;

    public ?string $message = null;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        ### Autorise extras HTML
        $resolver->setIgnoreUndefined();

        ### Obligatoire
        $resolver->setRequired('type');
        $resolver->setAllowedTypes('type', 'string');

        ### Optionnel avec default
        $resolver->setDefault('message', '');
        $resolver->setAllowedTypes('message', ['string', 'null']);

        ### Valeurs autorisées
        $resolver->setAllowedValues('type', self::TYPES);

        // Ajoute une valeur par défaut si absente
        if (!isset($data['type'])) {
            $data['type'] = 'notice';
        }

        // Normalise une valeur
        if (isset($data['type'])) {
            // $data['type']   = in_array($data['type'], self::TYPES, true) ? $data['type'] : 'notice';
            if ($data['type'] === 'notice') {
                $data['type'] = 'info';
            }

            if ($data['type'] === 'error') {
                $data['type'] = 'danger';
            }
        }

        return $data;
    }
}
