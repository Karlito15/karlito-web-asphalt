<?php

declare(strict_types=1);

namespace App\Infrastructure\DTO\Asec;

class CarDTO
{
    public string $brand;
    public string $model;
    public string $car_class;
    public int $max_stars;
    public array $stock;
//    public array $no_eip;
    public array $stars;
//    public array $oc;
//    public array $speed;
    public bool $evo = false;
    public array $bp_patterns;
    public array $upg_patterns;
    public array $upg_cost;
//    public array $upg_exp;

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function getClass(): string
    {
        return $this->car_class;
    }

    public function getMaxStars(): int
    {
        return $this->max_stars;
    }

    public function getStock(): array
    {
        return $this->stock;
    }

//    public function getNoEip(): array
//    {
//        return $this->no_eip;
//    }

    public function getStars(): array
    {
        return $this->stars;
    }

    /** Get Rank Values  */

    public function getRankStock(): ?int
    {
        return $this->getStock()['rank'];
    }

    public function getRank1(): ?int
    {
        return $this->getStars()['star_1']['rank'];
    }

    public function getRank2(): ?int
    {
        if (is_string($this->getStars()['star_2']['rank'])) {
            return null;
        }
        return $this->getStars()['star_2']['rank'];
    }

    public function getRank3(): ?int
    {
        if (is_string($this->getStars()['star_3']['rank'])) {
            return null;
        }
        return $this->getStars()['star_3']['rank'];
    }

    public function getRank4(): ?int
    {
        if (is_string($this->getStars()['star_4']['rank'])) {
            return null;
        }
        return $this->getStars()['star_4']['rank'];
    }

    public function getRank5(): ?int
    {
        if (is_string($this->getStars()['star_5']['rank'])) {
            return null;
        }
        return $this->getStars()['star_5']['rank'];
    }

    public function getRank6(): ?int
    {
        if (is_string($this->getStars()['star_6']['rank'])) {
            return null;
        }
        return $this->getStars()['star_6']['rank'];
    }

    /** Get Stat Min Values  */

    public function getStatMinSpeed(): ?float
    {
        return $this->getStock()['stats'][0];
    }

    public function getStatMinAcceleration(): ?float
    {
        return $this->getStock()['stats'][1];
    }

    public function getStatMinHandling(): ?float
    {
        return $this->getStock()['stats'][2];
    }

    public function getStatMinNitro(): ?float
    {
        return $this->getStock()['stats'][3];
    }

    /** Get Stat Max Values  */

    public function getStatMaxSpeed(): ?float
    {
        return match ($this->getMaxStars()) {
            3 => $this->getStars()['star_3']['stats'][0],
            4 => $this->getStars()['star_4']['stats'][0],
            5 => $this->getStars()['star_5']['stats'][0],
            6 => $this->getStars()['star_6']['stats'][0],
        };
    }

    public function getStatMaxAcceleration(): ?float
    {
        return match ($this->getMaxStars()) {
            3 => $this->getStars()['star_3']['stats'][1],
            4 => $this->getStars()['star_4']['stats'][1],
            5 => $this->getStars()['star_5']['stats'][1],
            6 => $this->getStars()['star_6']['stats'][1],
        };
    }

    public function getStatMaxHandling(): ?float
    {
        return match ($this->getMaxStars()) {
            3 => $this->getStars()['star_3']['stats'][2],
            4 => $this->getStars()['star_4']['stats'][2],
            5 => $this->getStars()['star_5']['stats'][2],
            6 => $this->getStars()['star_6']['stats'][2],
        };
    }

    public function getStatMaxNitro(): ?float
    {
        return match ($this->getMaxStars()) {
            3 => $this->getStars()['star_3']['stats'][3],
            4 => $this->getStars()['star_4']['stats'][3],
            5 => $this->getStars()['star_5']['stats'][3],
            6 => $this->getStars()['star_6']['stats'][3],
        };
    }

//    public function getOc(): array
//    {
//        return $this->oc;
//    }
//
//    public function getSpeed(): array
//    {
//        return $this->speed;
//    }

    public function isEvo(): bool
    {
        return $this->evo;
    }

    public function getBpPatterns(): array
    {
        return $this->bp_patterns;
    }

    /** Get Blueprints Values  */

    public function getStar1(): ?int
    {
        return $this->getBpPatterns()['unlock'];
    }

    public function getStar2(): ?int
    {
        return $this->getBpPatterns()['star2'];
    }

    public function getStar3(): ?int
    {
        return $this->getBpPatterns()['star3'];
    }

    public function getStar4(): ?int
    {
        return $this->getBpPatterns()['star4'];
    }

    public function getStar5(): ?int
    {
        return $this->getBpPatterns()['star5'];
    }

    public function getStar6(): ?int
    {
        return $this->getBpPatterns()['star6'];
    }

    public function isNeedKey(): bool
    {
        return $this->getStar1() === 0;
    }

    public function getUpgPatterns(): array
    {
        return $this->upg_patterns;
    }

    /** Get Upgrades Values  */

    public function getPatternStar1(): ?array
    {
        return $this->getUpgPatterns()['stars']['star_1'];
    }

    public function getPatternStar2(): ?array
    {
        return $this->getUpgPatterns()['stars']['star_2'];
    }

    public function getPatternStar3(): ?array
    {
        return $this->getUpgPatterns()['stars']['star_3'];
    }

    public function getPatternStar4(): ?array
    {
        return $this->getUpgPatterns()['stars']['star_4'];
    }

    public function getPatternStar5(): ?array
    {
        return $this->getUpgPatterns()['stars']['star_5'];
    }

    public function getPatternStar6(): ?array
    {
        return $this->getUpgPatterns()['stars']['star_6'];
    }

    public function getUpgCost(): array
    {
        return $this->upg_cost;
    }

    /** Get Costs Values  */

    public function getCostUpgrades(): array
    {
        return $this->getUpgCost()['lvl_cost'];
    }

    public function getCostImports(): array
    {
        return $this->getUpgCost()['parts_cost'];
    }

//    public function getUpgExp(): array
//    {
//        return $this->upg_exp;
//    }
}
