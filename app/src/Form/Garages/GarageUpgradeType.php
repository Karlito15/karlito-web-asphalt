<?php

declare(strict_types=1);

namespace App\Form\Garages;

use App\Entity\GarageUpgrade;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GarageUpgradeType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('speed', IntegerType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => 'text.speed',
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('acceleration', IntegerType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => 'text.acceleration',
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('handling', IntegerType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => 'text.handling',
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('nitro', IntegerType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => 'text.nitro',
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('common', IntegerType::class, [
                'attr'       => self::attrClassPrivate(36),
                'label'      => 'text.common',
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('rare', IntegerType::class, [
                'attr'       => self::attrClassPrivate(20),
                'label'      => 'text.rare',
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('epic', IntegerType::class, [
                'attr'       => self::attrClassPrivate(16),
                'label'      => 'text.epic',
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GarageUpgrade::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }

    /** PRIVATE METHODS */

    /**
     * @param int $max
     * @return array
     */
    private static function attrClassPrivate(int $max = 13): array
    {
        return [
            'autocomplete'  => 'off',
            'class'         => 'fira-code-bold fs-4 text-center text-primary',//  box--saphir blueprint-value
            'max'           => $max,
            'min'           => 0,
            'step'          => 1,
        ];
    }
}
