<?php

declare(strict_types=1);

namespace App\Form\Garages;

use App\Entity\GarageBlueprint;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GarageBlueprintType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event): void {
                ### Variables
                $form    = $event->getForm();
                $data    = $event->getData();
                $stars   = $data->getGarage()->getStars();
                $pattern = $data->getGarage()->getPatternBlueprint();

                $form->add('star1', IntegerType::class, [
                    'attr'       => self::attrClassPrivate($pattern->getStar1()),
                    'label'      => self::star(1),
                    'label_attr' => self::labelClass(),
                    'label_html' => true,
                    'required'   => false,
                ]);
                $form->add('star2', IntegerType::class, [
                    'attr'       => self::attrClassPrivate($pattern->getStar2()),
                    'label'      => self::star(2),
                    'label_attr' => self::labelClass(),
                    'label_html' => true,
                    'required'   => false,
                ]);
                $form->add('star3', IntegerType::class, [
                    'attr'       => self::attrClassPrivate($pattern->getStar3()),
                    'label'      => self::star(3),
                    'label_attr' => self::labelClass(),
                    'label_html' => true,
                    'required'   => false,
                ]);
                $form->add('star4', IntegerType::class, [
                    'attr'       => self::attrClassPrivate($pattern->getStar4()),
                    'label'      => self::star(4),
                    'label_attr' => self::labelClass(),
                    'label_html' => true,
                    'required'   => false,
                ]);
                $form->add('star5', IntegerType::class, [
                    'attr'       => self::attrClassPrivate($pattern->getStar5()),
                    'label'      => self::star(5),
                    'label_attr' => self::labelClass(),
                    'label_html' => true,
                    'required'   => false,
                ]);
                $form->add('star6', IntegerType::class, [
                    'attr'       => self::attrClassPrivate($pattern->getStar6()),
                    'label'      => self::star(6),
                    'label_attr' => self::labelClass(),
                    'label_html' => true,
                    'required'   => false,
                ]);

                if ($stars === 3) {
                    $form->remove('star4');
                    $form->remove('star5');
                    $form->remove('star6');
                }

                if ($stars === 4) {
                    $form->remove('star5');
                    $form->remove('star6');
                }

                if ($stars === 5) {
                    $form->remove('star6');
                }
            })
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'            => GarageBlueprint::class,
            'allow_extra_fields'    => false,
            'translation_domain'    => false,
        ]);
    }

    /** PRIVATE METHODS */

    /**
     * @param int|null $max
     * @return array
     */
    private static function attrClassPrivate(?int $max = null): array
    {
        return [
            'autocomplete'  => 'off',
            'class'         => 'poppins-bold fs-4 text-center text-primary-emphasis box--saphir blueprint-value',
            'max'           => $max,
            'min'           => 0,
            'inputmode'     => 'numeric',
        ];
    }
}
