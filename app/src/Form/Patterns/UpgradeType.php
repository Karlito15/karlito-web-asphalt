<?php

declare(strict_types=1);

namespace App\Form\Patterns;

use App\Entity\PatternUpgrade;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UpgradeType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'attr'          => [
                    'autocomplete'  => 'off',
                    'class'         => self::attrClass(),
                    'placeholder'   => 'form.placeholder.name',
                ],
                'label'         => 'text.name',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
//            ->add('star1')
//            ->add('star2')
//            ->add('star3')
//            ->add('star4')
//            ->add('star5')
//            ->add('star6')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PatternUpgrade::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }
}
