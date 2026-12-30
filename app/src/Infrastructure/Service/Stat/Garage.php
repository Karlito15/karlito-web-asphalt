<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Stat;

use App\Enum\SettingClass;
use App\Repository\GarageAppRepository;

final readonly class Garage
{
    // const array CLASSNAME = ['S', 'A', 'B', 'C', 'D'];

    public function __construct(
        private GarageAppRepository $repository,
    ) {}

    public function garageByClass(): array
    {
        list($repo, $A, $B, $C, $D, $S) = $this->extracted();

        return [
            $A->value() => $repo->countByClass('A'),
            $B->value() => $repo->countByClass('B'),
            $C->value() => $repo->countByClass('C'),
            $D->value() => $repo->countByClass('D'),
            $S->value() => $repo->countByClass('S'),
            'Total' => $repo->countByClass('T'),
        ];
    }

    public function statusByClass(): array
    {
        list($repo, $A, $B, $C, $D, $S) = $this->extracted();

        return [
            $A->value() => $repo->countStatusByClass()[0],
            $B->value() => $repo->countStatusByClass()[1],
            $C->value() => $repo->countStatusByClass()[2],
            $D->value() => $repo->countStatusByClass()[3],
            $S->value() => $repo->countStatusByClass()[4],
        ];
    }

    /**
     * @return array
     */
    protected function extracted(): array
    {
        ### Variables
        $repo   = $this->repository;
        $A      = SettingClass::A; // $A->value(), $A->rank(), $A->label()
        $B      = SettingClass::B; // $B->value(), $B->rank(), $B->label()
        $C      = SettingClass::C; // $C->value(), $C->rank(), $C->label()
        $D      = SettingClass::D; // $D->value(), $D->rank(), $D->label()
        $S      = SettingClass::S; // $S->value(), $S->rank(), $S->label()

        return [$repo, $A, $B, $C, $D, $S];
    }
}
