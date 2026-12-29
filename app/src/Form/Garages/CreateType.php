<?php

declare(strict_types=1);

namespace App\Form\Garages;

use App\Entity\GarageApp;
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

class CreateType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ### Garage
            ->add('model', TextType::class, [
                'attr'          => [
                    'autocomplete'  => 'off',
                    'class'         => self::attrClass(),
                    'placeholder'   => null,
                ],
                'label'         => 'text.model',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('gameUpdate', IntegerType::class, [
                'attr'      => [
                    'autocomplete'  => 'off',
                    'class'         => self::attrClass(),
                    'min'           => 1,
                ],
                'label'     => 'form.placeholder.update',
                'required'  => true,
                'trim'      => true,
            ])
            ->add('stars', ChoiceType::class, [
                'attr'          => self::attrSelectClass(),
                'choices'       => [
                    'form.3' => 3,
                    'form.4' => 4,
                    'form.5' => 5,
                    'form.6' => 6,
                ],
                'label'         => 'text.stars',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('class', EnumType::class, [
                'attr'          => self::attrSelectClass(),
                'class'         => SettingClass::class,
                'choice_label'  => fn (SettingClass $choice) => $choice->label(),
                'label'         => 'text.class',
                'placeholder'   => 'form.placeholder.class',
            ])
            ### Settings
            ->add('settingBrand', EntityType::class, [
                'attr'          => self::attrSelectClass(),
                // 'autocomplete'  => true,
                'choice_label'  => 'name',
                'class'         => SettingBrand::class,
                'empty_data'    => null,
                'label'         => 'text.brand',
                'placeholder'   => 'form.placeholder.brand',
                'required'      => true,
                'trim'          => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GarageApp::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }

//    /** PRIVATE METHODS */
//
//    /**
//     * @return string
//     */
//    private static function attrClassPrivate(): string
//    {
//        return self::attrClass();
//    }
//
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
