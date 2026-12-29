<?php

namespace App\Infrastructure\Helper;

use App\Entity\PatternBlueprint;
use App\Infrastructure\DTO\Asec\CarDTO;
use Symfony\Component\String\Slugger\AsciiSlugger;

class Asec
{

    /** SLUG METHODS */

    /**
     * @param CarDTO $carDTO
     * @return string
     */
    public static function getGarageSlug(CarDTO $carDTO): string
    {
        $slugger = new AsciiSlugger();

        return $slugger->slug($carDTO->getBrand() . '-' . $carDTO->getModel())->lower()->toString();
    }

    /**
     * @param CarDTO $carDTO
     * @return string
     */
    public static function getCostSlug(CarDTO $carDTO): string
    {
        $slugger = new AsciiSlugger();

        return $slugger->slug($carDTO->getMaxStars() . '-' . $carDTO->getClass() . '-' . array_sum(self::getCosts($carDTO)))->lower()->toString();
    }

    /**
     * @param CarDTO $carDTO
     * @return string
     */
    public static function getBlueprintSlug(CarDTO $carDTO): string
    {
        $entity = new PatternBlueprint();
        $entity->setStar1($carDTO->getStar1());
        $entity->setStar2($carDTO->getStar2());
        $entity->setStar3($carDTO->getStar3());
        $entity->setStar4($carDTO->getStar4());
        $entity->setStar5($carDTO->getStar5());
        $entity->setStar6($carDTO->getStar6());
        $entity->setTotal();
        $entity->setSlug();

        return $entity->getSlug();
    }

    /**
     * @param CarDTO $carDTO
     * @return string
     */
    public static function getUpgradeSlug(CarDTO $carDTO): string
    {
        $return_value = match ($carDTO->getMaxStars()) {
            3 => implode('', $carDTO->getPatternStar3()),
            4 => implode('', $carDTO->getPatternStar4()),
            5 => implode('', $carDTO->getPatternStar5()),
            6 => implode('', $carDTO->getPatternStar6()),
        };

        $slugger = new AsciiSlugger();

        if ($return_value == '105511' && implode('', $carDTO->getPatternStar2()) == '81100') {
            return $slugger->slug($carDTO->getMaxStars() . '-' . $carDTO->getClass() . '-' . $return_value . '-1')->lower()->toString();
        }

        if ($return_value == '105511' && implode('', $carDTO->getPatternStar2()) == '84400') {
            return $slugger->slug($carDTO->getMaxStars() . '-' . $carDTO->getClass() . '-' . $return_value . '-2')->lower()->toString();
        }

        return $slugger->slug($carDTO->getMaxStars() . '-' . $carDTO->getClass() . '-' . $return_value)->lower()->toString();
    }

    /** DATA METHODS */

    /**
     * @param CarDTO $carDTO
     * @return array|int|int[]
     */
    public static function getCostDatas(CarDTO $carDTO): array|int
    {
        if (count($carDTO->getCostUpgrades()) === 12) {
            $cost = [
                'SlugCost'      => self::getCostSlug($carDTO),
                'Level01'   => $carDTO->getCostUpgrades()[0],
                'Level02'   => $carDTO->getCostUpgrades()[1],
                'Level03'   => $carDTO->getCostUpgrades()[2],
                'Level04'   => $carDTO->getCostUpgrades()[3],
                'Level05'   => $carDTO->getCostUpgrades()[4],
                'Level06'   => $carDTO->getCostUpgrades()[5],
                'Level07'   => $carDTO->getCostUpgrades()[6],
                'Level08'   => $carDTO->getCostUpgrades()[7],
                'Level09'   => $carDTO->getCostUpgrades()[8],
                'Level10'   => $carDTO->getCostUpgrades()[9],
                'Level11'   => $carDTO->getCostUpgrades()[10],
                'Level12'   => $carDTO->getCostUpgrades()[11],
                'Level13'   => null,
                'Common'    => $carDTO->getCostImports()[0],
                'Rare'      => $carDTO->getCostImports()[1],
                'Epic'      => $carDTO->getCostImports()[2],
            ];
        }

        if (count($carDTO->getCostUpgrades()) === 13) {
            $cost = [
                'SlugCost'      => self::getCostSlug($carDTO),
                'Level01'   => $carDTO->getCostUpgrades()[0],
                'Level02'   => $carDTO->getCostUpgrades()[1],
                'Level03'   => $carDTO->getCostUpgrades()[2],
                'Level04'   => $carDTO->getCostUpgrades()[3],
                'Level05'   => $carDTO->getCostUpgrades()[4],
                'Level06'   => $carDTO->getCostUpgrades()[5],
                'Level07'   => $carDTO->getCostUpgrades()[6],
                'Level08'   => $carDTO->getCostUpgrades()[7],
                'Level09'   => $carDTO->getCostUpgrades()[8],
                'Level10'   => $carDTO->getCostUpgrades()[9],
                'Level11'   => $carDTO->getCostUpgrades()[10],
                'Level12'   => $carDTO->getCostUpgrades()[11],
                'Level13'   => $carDTO->getCostUpgrades()[12],
                'Common'    => $carDTO->getCostImports()[0],
                'Rare'      => $carDTO->getCostImports()[1],
                'Epic'      => $carDTO->getCostImports()[2],
            ];
        }
        return $cost;
    }

    /**
     * @param CarDTO $carDTO
     * @return array<int>
     */
    public static function getBlueprintDatas(CarDTO $carDTO): array
    {
        $subTotal       = ($carDTO->getStar2() + $carDTO->getStar3() + $carDTO->getStar4() + $carDTO->getStar5() + $carDTO->getStar6());
        $total          = $carDTO->getStar1() + $subTotal;

        return [
            'SlugBpt'   => self::getBlueprintSlug($carDTO),
            'Star1'     => $carDTO->getStar1(),
            'Star2'     => $carDTO->getStar2(),
            'Star3'     => $carDTO->getStar3(),
            'Star4'     => $carDTO->getStar4(),
            'Star5'     => $carDTO->getStar5(),
            'Star6'     => $carDTO->getStar6(),
            'Total'     => $total,
        ];
    }

    /**
     * @param CarDTO $carDTO
     * @return array<int>
     */
    public static function getRankDatas(CarDTO $carDTO): array
    {
        return [
            $carDTO->getRankStock(),
            $carDTO->getRank1(),
            $carDTO->getRank2(),
            $carDTO->getRank3(),
            $carDTO->getRank4(),
            $carDTO->getRank5(),
            $carDTO->getRank6()
        ];
    }

    /**
     * @param CarDTO $carDTO
     * @return array<int>
     */
    public static function getStatMinDatas(CarDTO $carDTO): array
    {
        return [
            $carDTO->getStatMinSpeed(),
            $carDTO->getStatMinAcceleration(),
            $carDTO->getStatMinHandling(),
            $carDTO->getStatMinNitro()
        ];
    }

    /**
     * @param CarDTO $carDTO
     * @return array<int>
     */
    public static function getStatMaxDatas(CarDTO $carDTO): array
    {
        return [
            $carDTO->getStatMaxSpeed(),
            $carDTO->getStatMaxAcceleration(),
            $carDTO->getStatMaxHandling(),
            $carDTO->getStatMaxNitro()
        ];
    }

    /**
     * @param CarDTO $carDTO
     * @return array<int>
     */
    public static function getUpgradeDatas(CarDTO $carDTO): array
    {
        return [
            'SlugUpg'   => self::getUpgradeSlug($carDTO),
            'Star1'     => implode('-', $carDTO->getPatternStar1()),
            'Star2'     => implode('-', $carDTO->getPatternStar2()),
            'Star3'     => implode('-', $carDTO->getPatternStar3()),
            'Star4'     => implode('-', $carDTO->getPatternStar4()),
            'Star5'     => implode('-', $carDTO->getPatternStar5()),
            'Star6'     => implode('-', $carDTO->getPatternStar6()),
        ];
    }

    /** DATA METHODS */

    /**
     * @param $array
     * @param $key
     * @return array
     */
    public static function unique_multi_array($array, $key): array
    {
        $temp_array = [];
        $i = 0;
        $key_array = [];

        foreach($array as $val)
        {
            if (!in_array($val[$key], $key_array, true))
            {
                $key_array[$i] = $val[$key];
                $temp_array[$i] = $val;
            }
            $i++;
        }

        return $temp_array;
    }

    /** PRIVATE METHODS */

    /**
     * @param CarDTO $carDTO
     * @return array<int>
     */
    private static function getCosts(CarDTO $carDTO): array
    {
        return array_merge($carDTO->getCostUpgrades(), $carDTO->getCostImports());
    }
}
