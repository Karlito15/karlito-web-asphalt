<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\GarageStatusRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: GarageStatusRepository::class)]
#[ORM\Table(name: 'garage_status')]
#[ORM\Index(name: 'garage_status_idx', columns: ['id'])]
#[ORM\HasLifecycleCallbacks]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: true)]
class GarageStatus
{
    use TimestampableEntity, SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(nullable: true, options: ['unsigned' => true])]
    #[Assert\Type(type: ['integer'])]
    #[Groups(['index'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    #[Groups(['index', 'migration'])]
    private bool $isNeedKey = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    #[Groups(['index', 'migration'])]
    private bool $isUnblock = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    #[Groups(['index', 'migration'])]
    private bool $isGold = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    #[Groups(['index', 'migration'])]
    private bool $isToUpgrade = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    #[Groups(['index', 'migration'])]
    private bool $isEvo = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    #[Groups(['index', 'migration'])]
    private bool $isEventClass = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: false, options: ['default' => false])]
    #[Groups(['index', 'migration'])]
    private bool $isArchived = false;

    #[ORM\OneToOne(targetEntity: GarageApp::class, inversedBy: 'status', cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'garage_id', referencedColumnName: 'id', nullable: true)]
    #[Groups(['filter'])]
    private ?GarageApp $garage = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isNeedKey(): ?bool
    {
        return $this->isNeedKey;
    }

    public function setIsNeedKey(bool $isNeedKey): static
    {
        $this->isNeedKey = $isNeedKey;

        return $this;
    }

    public function isUnblock(): ?bool
    {
        return $this->isUnblock;
    }

    public function setIsUnblock(bool $isUnblock): static
    {
        $this->isUnblock = $isUnblock;

        return $this;
    }

    public function isGold(): ?bool
    {
        return $this->isGold;
    }

    public function setIsGold(bool $isGold): static
    {
        $this->isGold = $isGold;

        return $this;
    }

    public function isToUpgrade(): ?bool
    {
        return $this->isToUpgrade;
    }

    public function setIsToUpgrade(bool $isToUpgrade): static
    {
        $this->isToUpgrade = $isToUpgrade;

        return $this;
    }

    public function isEvo(): ?bool
    {
        return $this->isEvo;
    }

    public function setIsEvo(bool $isEvo): static
    {
        $this->isEvo = $isEvo;

        return $this;
    }

    public function isEventClass(): ?bool
    {
        return $this->isEventClass;
    }

    public function setIsEventClass(bool $isEventClass): static
    {
        $this->isEventClass = $isEventClass;

        return $this;
    }

    public function isArchived(): ?bool
    {
        return $this->isArchived;
    }

    public function setIsArchived(bool $isArchived): static
    {
        $this->isArchived = $isArchived;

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
