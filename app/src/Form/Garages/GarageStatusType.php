<?php

declare(strict_types=1);

namespace App\Form\Garages;

use App\Entity\GarageStatus;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GarageStatusType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('isToUpgrade', CheckboxType::class, [
                'attr'          => self::attrClassPrivate(),
                'label'         => 'text.to.upgrade',
                'label_attr'    => self::attrLabelPrivate(),
                'required'      => false,
            ])
            ->add('isEvo', CheckboxType::class, [
                'attr'          => self::attrClassPrivate(),
                'label'         => 'text.evo',
                'label_attr'    => self::attrLabelPrivate(),
                'required'      => false,
            ])
            ->add('isEventClass', CheckboxType::class, [
                'attr'          => self::attrClassPrivate(),
                'label'         => 'text.event.class',
                'label_attr'    => self::attrLabelPrivate(),
                'required'      => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GarageStatus::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }

    /** PRIVATE METHODS */

    /**
     * @return array
     */
    private static function attrClassPrivate(): array
    {
        return [
            'class' => 'btn-check'
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function attrLabelPrivate(): array
    {
        return [
            'class' => 'btn btn-outline-secondary w-100',
        ];
    }
}
