<?php

declare(strict_types=1);

namespace App\Form\Garages;

use App\Entity\GarageApp;
use App\Entity\PatternBlueprint;
use App\Entity\PatternCost;
use App\Entity\PatternUpgrade;
use App\Entity\SettingBrand;
use App\Enum\SettingClass;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UpdateType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            /** 1st Line */
            ### Settings
            ->add('settingBrand', EntityType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                // 'autocomplete'  => true,
                'choice_label'  => 'name',
                'class'         => SettingBrand::class,
                'label'         => 'text.brand',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.brand',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('model', TextType::class, [
                'attr'          => [
                    'autocomplete'  => 'off',
                    'class'         => self::attrClass(),
                    'placeholder'   => 'form.placeholder.model',
                ],
                'label'         => 'text.model',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('class', EnumType::class, [
                'attr'          => self::attrSelectClass(),
                'class'         => SettingClass::class,
                'choice_label'  => fn (SettingClass $choice) => $choice->label(),
                'label'         => 'text.class',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'form.placeholder.class',
            ])
            ->add('stars', ChoiceType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                'choices'       => [
                    'form.3' => 3,
                    'form.4' => 4,
                    'form.5' => 5,
                    'form.6' => 6,
                ],
                'label'         => 'text.stars',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.stars',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('gameUpdate', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClass(),
                    'min'          => 0,
                    'placeholder'  => 'form.placeholder.game.update',
                ],
                'label'         => 'text.game.update',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            /** 2nd Line */
            ->add('level', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClassPrivate(),
                    'max'          => 13,
                    'min'          => 0,
                    'placeholder'  => 'form.placeholder.level',
                ],
                'label'         => 'text.level',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('epic', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClassPrivate(),
                    'max'          => 16,
                    'min'          => 0,
                    'placeholder'  => 'form.placeholder.epic',
                ],
                'label'         => 'text.epic',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('evo', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClassPrivate(),
                    'max'          => 24,
                    'min'          => 0,
                    'placeholder'  => 'form.placeholder.evo',
                ],
                'label'         => 'text.evo',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('orderCar', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClassPrivate(),
                    'max'          => 200,
                    'min'          => 0,
                    'placeholder'  => 'text.order.class',
                ],
                'label'         => 'text.order.class',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('orderStat', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClassPrivate(),
                    'max'          => 200,
                    'min'          => 0,
                    'placeholder'  => 'text.order.stat',
                ],
                'disabled'      => true,
                'label'         => 'text.order.stat',
                'label_attr'    => self::labelClass(),
                'required'      => false,
                'trim'          => true,
            ])
            /** 3rd Line */
            ->add('patternBlueprint', EntityType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                'class'         => PatternBlueprint::class,
                'label'         => 'text.blueprint',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.blueprint',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('patternCost', EntityType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                'class'         => PatternCost::class,
                'label'         => 'text.cost',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.cost',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('patternUpgrade', EntityType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                'class'         => PatternUpgrade::class,
                'label'         => 'text.upgrade',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.upgrade',
                'required'      => true,
                'trim'          => true,
            ])
            ### OneToOne
            ->add('blueprint', GarageBlueprintType::class)
//            ->add('gauntletRate', GarageGauntletRateType::class)
            ->add('rank', GarageRankType::class)
            ->add('statCurrent', GarageStatCurrentType::class)
            ->add('statMax', GarageStatMaxType::class)
            ->add('statMin', GarageStatMinType::class)
            ->add('status', GarageStatusType::class)
            ->add('upgrade', GarageUpgradeType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GarageApp::class,
            'allow_extra_fields' => true,
            'translation_domain' => 'messages',
        ]);
    }

    /** PRIVATE METHODS */

    /**
     * @return string
     */
    private static function attrClassPrivate(): string
    {
        return 'poppins-bold fs-5 text-white-50 text-center';
    }

//    /**
//     * @return array
//     */
//    private static function attrSelectClassPrivate(): array
//    {
//        return [
//            'class' => self::attrClassPrivate(),
//        ];
//    }
}
