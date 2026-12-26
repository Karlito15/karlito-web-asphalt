<?php

namespace App\Form\Apps;

use App\Entity\InventoryApp;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InventoryAppType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('category')
            ->add('label')
            ->add('filter')
            ->add('position')
            ->add('value', NumberType::class, [
                'attr'          => [
                    'autocomplete'   => 'off',
                    'autocapitalize' => 'none',
                    'class'          => 'text-end fw-bolder p-xxl-0',// form-control-plaintext
                    'maxlength'      => 10,
                    'minlength'      => 0,
                ],
                'html5'         => true,
                'label'         => 'text.value',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'row_attr'      => self::labelClass(),
                'trim'          => true,
            ])
            ->add('active')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => InventoryApp::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }
}
