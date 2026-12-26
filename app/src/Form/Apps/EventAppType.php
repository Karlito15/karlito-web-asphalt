<?php

namespace App\Form\Apps;

use App\Entity\EventApp;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EventAppType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('startedAt', null, [
                'widget' => 'single_text'
            ])
            ->add('endedAt', null, [
                'widget' => 'single_text'
            ])
            ->add('name')
            ->add('stepNumber')
            ->add('configuration')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EventApp::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }
}
