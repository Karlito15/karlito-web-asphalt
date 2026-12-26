<?php

declare(strict_types=1);

namespace App\Infrastructure\Abstract\Form;

use Symfony\Component\Form\AbstractType;

class AbstractForm extends AbstractType
{
    /**
     * @return string
     */
    public function getBlockPrefix(): string
    {
        return '';
    }

    /**
     * @return string
     */
    public static function attrClass(): string
    {
        return 'poppins-bold fs-5 text-white-50';
    }

    /**
     * @return array
     */
    public static function attrSelectClass(): array
    {
        return [
            'class' => self::attrClass(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function labelClass(): array
    {
        return [
            'class' => 'fs-4 poppins-bold',
        ];
    }

    /**
     * @return array
     */
    public static function labelAttrStat(): array
    {
        return [];
    }

    /**
     * @param int $number
     * @return string
     */
    public static function star(int $number = 0): string
    {
        $star = '<i class="fa-solid fa-star text-warning"></i>';

        return match ($number) {
            1 => $star,
            2 => $star . $star,
            3 => $star . $star . $star,
            4 => $star . $star . $star . $star,
            5 => $star . $star . $star . $star . $star,
            6 => $star . $star . $star . $star . $star . $star,
            default => '<i class="fa-regular fa-star text-white"></i>',
        };
    }
}
