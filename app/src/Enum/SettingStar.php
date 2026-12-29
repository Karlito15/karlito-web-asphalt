<?php

namespace App\Enum;

enum SettingStar: int
{
    case Three = 3;
    case Four = 4;
    case Five = 5;

    case Six = 6;

    public function label(): int
    {
        return $this->value;
    }
}
