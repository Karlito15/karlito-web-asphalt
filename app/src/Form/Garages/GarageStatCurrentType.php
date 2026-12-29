<?php

declare(strict_types=1);

namespace App\Form\Garages;

use App\Entity\GarageStatCurrent;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GarageStatCurrentType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('speed', NumberType::class, [
                'attr'       => self::attrSelectClass(),
                'label'      => 'text.stat.current',
                'label_attr' => self::labelAttrStat(),
                'scale'      => 2,
                'required'   => false,
            ])
            ->add('acceleration', NumberType::class, [
                'attr'       => self::attrSelectClass(),
                'label'      => 'text.stat.current',
                'label_attr' => self::labelAttrStat(),
                'scale'      => 2,
                'required'   => false,
            ])
            ->add('handling', NumberType::class, [
                'attr'       => self::attrSelectClass(),
                'label'      => 'text.stat.current',
                'label_attr' => self::labelAttrStat(),
                'scale'      => 2,
                'required'   => false,
            ])
            ->add('nitro', NumberType::class, [
                'attr'       => self::attrSelectClass(),
                'label'      => 'text.stat.current',
                'label_attr' => self::labelAttrStat(),
                'scale'      => 2,
                'required'   => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'         => GarageStatCurrent::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }
}
