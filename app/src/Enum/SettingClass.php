<?php

declare(strict_types=1);

namespace App\Enum;

enum SettingClass: string
{
    case D = 'D';
    case C = 'C';
    case B = 'B';
    case A = 'A';
    case S = 'S';

    /**
     * Label
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::D => 'Class D',
            self::C => 'Class C',
            self::B => 'Class B',
            self::A => 'Class A',
            self::S => 'Class S',
        };
    }

    /**
     * Value
     *
     * @return string
     */
    public function value(): string
    {
        return match ($this) {
            self::D => 'D',
            self::C => 'C',
            self::B => 'B',
            self::A => 'A',
            self::S => 'S',
        };
    }

    /**
     * Ordre de tri du plus bas au plus haut.
     *
     * @return int
     */
    public function rank(): int
    {
        return match ($this) {
            self::D => 1,
            self::C => 2,
            self::B => 3,
            self::A => 4,
            self::S => 5,
        };
    }
}
