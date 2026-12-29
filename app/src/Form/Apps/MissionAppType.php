<?php

namespace App\Form\Apps;

use App\Entity\MissionApp;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MissionAppType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('week')
            ->add('class')
            ->add('region')
            ->add('current')
            ->add('target')
            ->add('points')
            ->add('isFinished')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MissionApp::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }
}
