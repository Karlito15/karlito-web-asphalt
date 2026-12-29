<?php

declare(strict_types=1);

namespace App\Form\Races;

use App\Entity\RaceRegion;
use App\Entity\RaceTrack;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TrackType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nameEnglish', TextType::class, [
                'attr'          => [
                    'autocomplete'  => 'off',
                    'class'         => self::attrClass(),
                    'placeholder'   => 'form.placeholder.track',
                ],
                'label'         => 'text.track.english',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('nameFrench', TextType::class, [
                'attr'          => [
                    'autocomplete'  => 'off',
                    'class'         => self::attrClass(),
                    'placeholder'   => 'form.placeholder.track',
                ],
                'label'         => 'text.track.french',
                'required'      => false,
                'trim'          => true,
            ])
            ->add('region', EntityType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                'class'         => RaceRegion::class,
                'label'         => 'text.region',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.region',
                'required'      => true,
                'trim'          => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RaceTrack::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }
}
