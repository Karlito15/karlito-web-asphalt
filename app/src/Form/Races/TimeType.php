<?php

declare(strict_types=1);

namespace App\Form\Races;

use App\Entity\RaceTime;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TimeType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('value', NumberType::class, [
                'attr'          => [
                    'autocomplete'  => 'off',
                    'class'         => self::attrClass(),
                    'placeholder'   => 'form.placeholder.time',
                ],
                'html5'         => true,
                'label'         => 'text.time',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RaceTime::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }
}
