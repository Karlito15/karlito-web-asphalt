<?php

declare(strict_types=1);

namespace App\Form\Patterns;

use App\Entity\PatternBlueprint;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BlueprintType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('star1', IntegerType::class, [
                'required' => false,
                'trim' => true,
            ])
            ->add('star2', IntegerType::class, [
                'required' => false,
                'trim' => true,
            ])
            ->add('star3', IntegerType::class, [
                'required' => false,
                'trim' => true,
            ])
            ->add('star4', IntegerType::class, [
                'required' => false,
                'trim' => true,
            ])
            ->add('star5', IntegerType::class, [
                'required' => false,
                'trim' => true,
            ])
            ->add('star6', IntegerType::class, [
                'required' => false,
                'trim' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PatternBlueprint::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }
}
