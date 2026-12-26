<?php

declare(strict_types=1);

namespace App\Form\Races;

use App\Entity\RaceMode;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ModeType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'attr'      => [
                    'autocomplete'  => 'off',
                    'class'         => self::attrClass(),
                    'placeholder'   => 'text.mode',
                ],
                'label'     => 'text.mode',
                'label_attr'    => self::labelClass(),
                'required'  => true,
                'trim'      => true,

            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RaceMode::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }
}
