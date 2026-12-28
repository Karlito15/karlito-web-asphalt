<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\GarageProgressRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: GarageProgressRepository::class)]
#[ORM\Table(name: 'garage_progress')]
#[ORM\Index(name: 'garage_progress_idx', columns: ['id'])]
#[ORM\HasLifecycleCallbacks]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: true)]
class GarageProgress
{
    use TimestampableEntity, SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(nullable: true, options: ['unsigned' => true])]
    #[Assert\Type(type: ['integer'])]
    #[Groups(['index'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullStar1 = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullStar2 = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullStar3 = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullStar4 = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullStar5 = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullStar6 = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullBlueprint = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isToInstallSpeed = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullSpeed = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isToInstallAcceleration = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullAcceleration = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isToInstallHandling = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullHandling = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isToInstallNitro = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullNitro = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isToInstallUpgrade = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullUpgrade = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isToInstallCommon = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullCommon = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isToInstallRare = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullRare = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isToInstallEpic = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullEpic = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isToInstallImport = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullImport = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isToGold = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    private bool $isFullEvo = false;

    #[ORM\OneToOne(targetEntity: GarageApp::class, inversedBy: 'progress', cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'garage_id', referencedColumnName: 'id', nullable: true)]
    #[Groups(['filter'])]
    private ?GarageApp $garage = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isFullStar1(): ?bool
    {
        return $this->isFullStar1;
    }

    public function setIsFullStar1(bool $isFullStar1): static
    {
        $this->isFullStar1 = $isFullStar1;

        return $this;
    }

    public function isFullStar2(): ?bool
    {
        return $this->isFullStar2;
    }

    public function setIsFullStar2(bool $isFullStar2): static
    {
        $this->isFullStar2 = $isFullStar2;

        return $this;
    }

    public function isFullStar3(): ?bool
    {
        return $this->isFullStar3;
    }

    public function setIsFullStar3(bool $isFullStar3): static
    {
        $this->isFullStar3 = $isFullStar3;

        return $this;
    }

    public function isFullStar4(): ?bool
    {
        return $this->isFullStar4;
    }

    public function setIsFullStar4(bool $isFullStar4): static
    {
        $this->isFullStar4 = $isFullStar4;

        return $this;
    }

    public function isFullStar5(): ?bool
    {
        return $this->isFullStar5;
    }

    public function setIsFullStar5(bool $isFullStar5): static
    {
        $this->isFullStar5 = $isFullStar5;

        return $this;
    }

    public function isFullStar6(): ?bool
    {
        return $this->isFullStar6;
    }

    public function setIsFullStar6(bool $isFullStar6): static
    {
        $this->isFullStar6 = $isFullStar6;

        return $this;
    }

    public function isFullBlueprint(): ?bool
    {
        return $this->isFullBlueprint;
    }

    public function setIsFullBlueprint(bool $isFullBlueprint): static
    {
        $this->isFullBlueprint = $isFullBlueprint;

        return $this;
    }

    public function isToInstallSpeed(): ?bool
    {
        return $this->isToInstallSpeed;
    }

    public function setIsToInstallSpeed(bool $isToInstallSpeed): static
    {
        $this->isToInstallSpeed = $isToInstallSpeed;

        return $this;
    }

    public function isFullSpeed(): ?bool
    {
        return $this->isFullSpeed;
    }

    public function setIsFullSpeed(bool $isFullSpeed): static
    {
        $this->isFullSpeed = $isFullSpeed;

        return $this;
    }

    public function isToInstallAcceleration(): ?bool
    {
        return $this->isToInstallAcceleration;
    }

    public function setIsToInstallAcceleration(bool $isToInstallAcceleration): static
    {
        $this->isToInstallAcceleration = $isToInstallAcceleration;

        return $this;
    }

    public function isFullAcceleration(): ?bool
    {
        return $this->isFullAcceleration;
    }

    public function setIsFullAcceleration(bool $isFullAcceleration): static
    {
        $this->isFullAcceleration = $isFullAcceleration;

        return $this;
    }

    public function isToInstallHandling(): ?bool
    {
        return $this->isToInstallHandling;
    }

    public function setIsToInstallHandling(bool $isToInstallHandling): static
    {
        $this->isToInstallHandling = $isToInstallHandling;

        return $this;
    }

    public function isFullHandling(): ?bool
    {
        return $this->isFullHandling;
    }

    public function setIsFullHandling(bool $isFullHandling): static
    {
        $this->isFullHandling = $isFullHandling;

        return $this;
    }

    public function isToInstallNitro(): ?bool
    {
        return $this->isToInstallNitro;
    }

    public function setIsToInstallNitro(bool $isToInstallNitro): static
    {
        $this->isToInstallNitro = $isToInstallNitro;

        return $this;
    }

    public function isFullNitro(): ?bool
    {
        return $this->isFullNitro;
    }

    public function setIsFullNitro(bool $isFullNitro): static
    {
        $this->isFullNitro = $isFullNitro;

        return $this;
    }

    public function isToInstallUpgrade(): ?bool
    {
        return $this->isToInstallUpgrade;
    }

    public function setIsToInstallUpgrade(bool $isToInstallUpgrade): static
    {
        $this->isToInstallUpgrade = $isToInstallUpgrade;

        return $this;
    }

    public function isFullUpgrade(): ?bool
    {
        return $this->isFullUpgrade;
    }

    public function setIsFullUpgrade(bool $isFullUpgrade): static
    {
        $this->isFullUpgrade = $isFullUpgrade;

        return $this;
    }

    public function isToInstallCommon(): ?bool
    {
        return $this->isToInstallCommon;
    }

    public function setIsToInstallCommon(bool $isToInstallCommon): static
    {
        $this->isToInstallCommon = $isToInstallCommon;

        return $this;
    }

    public function isFullCommon(): ?bool
    {
        return $this->isFullCommon;
    }

    public function setIsFullCommon(bool $isFullCommon): static
    {
        $this->isFullCommon = $isFullCommon;

        return $this;
    }

    public function isToInstallRare(): ?bool
    {
        return $this->isToInstallRare;
    }

    public function setIsToInstallRare(bool $isToInstallRare): static
    {
        $this->isToInstallRare = $isToInstallRare;

        return $this;
    }

    public function isFullRare(): ?bool
    {
        return $this->isFullRare;
    }

    public function setIsFullRare(bool $isFullRare): static
    {
        $this->isFullRare = $isFullRare;

        return $this;
    }

    public function isToInstallEpic(): ?bool
    {
        return $this->isToInstallEpic;
    }

    public function setIsToInstallEpic(bool $isToInstallEpic): static
    {
        $this->isToInstallEpic = $isToInstallEpic;

        return $this;
    }

    public function isFullEpic(): ?bool
    {
        return $this->isFullEpic;
    }

    public function setIsFullEpic(bool $isFullEpic): static
    {
        $this->isFullEpic = $isFullEpic;

        return $this;
    }

    public function isToInstallImport(): ?bool
    {
        return $this->isToInstallImport;
    }

    public function setIsToInstallImport(bool $isToInstallImport): static
    {
        $this->isToInstallImport = $isToInstallImport;

        return $this;
    }

    public function isFullImport(): ?bool
    {
        return $this->isFullImport;
    }

    public function setIsFullImport(bool $isFullImport): static
    {
        $this->isFullImport = $isFullImport;

        return $this;
    }

    public function isToGold(): ?bool
    {
        return $this->isToGold;
    }

    public function setIsToGold(bool $isToGold): static
    {
        $this->isToGold = $isToGold;

        return $this;
    }

    public function isFullEvo(): ?bool
    {
        return $this->isFullEvo;
    }

    public function setIsFullEvo(bool $isFullEvo): static
    {
        $this->isFullEvo = $isFullEvo;

        return $this;
    }

    public function getGarage(): ?GarageApp
    {
        return $this->garage;
    }

    public function setGarage(?GarageApp $garage): static
    {
        $this->garage = $garage;

        return $this;
    }
}
