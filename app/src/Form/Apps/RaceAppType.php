<?php

namespace App\Form\Apps;

use App\Entity\RaceApp;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RaceAppType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('orderRace')
            ->add('isFinished')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RaceApp::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }
}
