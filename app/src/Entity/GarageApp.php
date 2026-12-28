<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\SettingClass;
use App\Repository\GarageAppRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use RuntimeException;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\String\Slugger\AsciiSlugger;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: GarageAppRepository::class)]
#[ORM\Table(name: 'garage_app')]
#[ORM\Index(name: 'garage_app_idx', columns: ['slug'])]
#[ORM\HasLifecycleCallbacks]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: true)]
#[UniqueEntity('slug')]
class GarageApp
{
    use TimestampableEntity, SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(nullable: true, options: ['unsigned' => true])]
    #[Assert\Type(type: ['integer'])]
    #[Groups(['index'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::SMALLINT, length: 1, nullable: false, options: ['default' => 3, 'unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Range(min: 3, max: 6)]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private int $stars = 3;

    #[ORM\Column(type: Types::SMALLINT, length: 2, nullable: false, options: ['default' => 0, 'unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private int $gameUpdate = 0;

    #[ORM\Column(type: Types::SMALLINT, length: 2, nullable: false, options: ['default' => 200, 'unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Range(min: 1, max: 200)]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private int $orderCar = 200;

    #[ORM\Column(type: Types::SMALLINT, length: 2, nullable: false, options: ['default' => 200, 'unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Range(min: 1, max: 200)]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private int $orderStat = 200;

    #[ORM\Column(type: Types::SMALLINT, length: 2, nullable: false, options: ['default' => 0, 'unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Range(min: 0, max: 13)]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private int $level = 0;

    #[ORM\Column(type: Types::SMALLINT, length: 2, nullable: false, options: ['default' => 0, 'unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Range(min: 0, max: 16)]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private int $epic = 0;

    #[ORM\Column(type: Types::SMALLINT, nullable: false, options: ['default' => 0, 'unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Range(min: 0, max: 24)]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private int $evo = 0;

    #[ORM\Column(type: Types::STRING, length: 128, nullable: false)]
    #[Assert\Length(min: 1, max: 128)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Type(type: 'string')]
    #[Groups(['index', 'migration'])]
    private string $model;

    #[ORM\Column(type: Types::STRING, length: 1, nullable: false, enumType: SettingClass::class)]
    #[Groups(['index', 'migration'])]
    private SettingClass $class;

    #[ORM\Column(type: Types::STRING, length: 255, unique: true, nullable: false)]
    #[Assert\Length(min: 1, max: 255)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Type(type: 'string')]
    #[Groups(['index', 'migration'])]
    private string $slug;

    #[ORM\Column(type: Types::STRING, length: 255, unique: true, nullable: true)]
    #[Assert\Type(type: 'string')]
    #[Groups(['index', 'migration'])]
    private ?string $uuid = null;

    #[ORM\OneToOne(targetEntity: GarageBalanceAmount::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageBalanceAmount $amount = null;

    #[ORM\OneToOne(targetEntity: GarageBalanceDue::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageBalanceDue $due = null;

    #[ORM\OneToOne(targetEntity: GarageBalancePaid::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageBalancePaid $paid = null;

    #[ORM\OneToOne(targetEntity: GarageBlueprint::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageBlueprint $blueprint = null;

    #[ORM\OneToOne(targetEntity: GarageGauntletRate::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageGauntletRate $gauntletRate = null;

    #[ORM\OneToOne(targetEntity: GarageProgress::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageProgress $progress = null;

    #[ORM\OneToOne(targetEntity: GarageRank::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageRank $rank = null;

    #[ORM\OneToOne(targetEntity: GarageStatCurrent::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageStatCurrent $statCurrent = null;

    #[ORM\OneToOne(targetEntity: GarageStatMax::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageStatMax $statMax = null;

    #[ORM\OneToOne(targetEntity: GarageStatMin::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageStatMin $statMin = null;

    #[ORM\OneToOne(targetEntity: GarageStatus::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'sheet'])]
    private ?GarageStatus $status = null;

    #[ORM\OneToOne(targetEntity: GarageUpgrade::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private ?GarageUpgrade $upgrade = null;

    #[ORM\ManyToOne(targetEntity: PatternBlueprint::class, cascade: ['persist'], fetch: 'EAGER', inversedBy: 'garage')]
    #[ORM\JoinColumn(name: 'pattern_blueprint_id', referencedColumnName: 'id', unique: false, nullable: false)]
    #[Assert\Type(PatternBlueprint::class)]
    #[Groups(['index', 'migration'])]
    private ?PatternBlueprint $patternBlueprint = null;

    #[ORM\ManyToOne(targetEntity: PatternCost::class, cascade: ['persist'], fetch: 'EAGER', inversedBy: 'garage')]
    #[ORM\JoinColumn(name: 'pattern_cost_id', referencedColumnName: 'id', unique: false, nullable: false)]
    #[Assert\Type(PatternCost::class)]
    #[Groups(['index', 'migration'])]
    private ?PatternCost $patternCost = null;

    #[ORM\ManyToOne(targetEntity: PatternUpgrade::class, cascade: ['persist'], fetch: 'EAGER', inversedBy: 'garage')]
    #[ORM\JoinColumn(name: 'pattern_upgrade_id', referencedColumnName: 'id', unique: false, nullable: false)]
    #[Assert\Type(PatternUpgrade::class)]
    #[Groups(['index', 'migration'])]
    private ?PatternUpgrade $patternUpgrade = null;

    #[ORM\ManyToOne(targetEntity: SettingBrand::class, cascade: ['persist'], fetch: 'EAGER', inversedBy: 'garage')]
    #[ORM\JoinColumn(name: 'setting_brand_id', referencedColumnName: 'id', unique: false, nullable: false)]
    #[Assert\Type(SettingBrand::class)]
    #[Groups(['index', 'migration'])]
    private ?SettingBrand $settingBrand = null;

    public function __toString(): string
    {
        return $this->getSlug();
    }

    public function __construct()
    {
        $this->uuid = Uuid::v7()->toString();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStars(): ?int
    {
        return $this->stars;
    }

    public function setStars(int $stars): static
    {
        $this->stars = $stars;

        return $this;
    }

    public function getGameUpdate(): ?int
    {
        return $this->gameUpdate;
    }

    public function setGameUpdate(int $gameUpdate): static
    {
        $this->gameUpdate = $gameUpdate;

        return $this;
    }

    public function getOrderCar(): ?int
    {
        return $this->orderCar;
    }

    public function setOrderCar(int $orderCar): static
    {
        $this->orderCar = $orderCar;

        return $this;
    }

    public function getOrderStat(): ?int
    {
        return $this->orderStat;
    }

    public function setOrderStat(int $ordeSstat): static
    {
        $this->orderStat = $ordeSstat;

        return $this;
    }

    public function getLevel(): ?int
    {
        return $this->level;
    }

    public function setLevel(int $level): static
    {
        $this->level = $level;

        return $this;
    }

    public function getEpic(): ?int
    {
        return $this->epic;
    }

    public function setEpic(int $epic): static
    {
        $this->epic = $epic;

        return $this;
    }

    public function getEvo(): ?int
    {
        return $this->evo;
    }

    public function setEvo(int $evo): static
    {
        $this->evo = $evo;

        return $this;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(string $model): static
    {
        $this->model = $model;

        return $this;
    }

    public function getClass(): SettingClass
    {
        return $this->class;
    }

    public function setClass(SettingClass $class): static
    {
        $this->class = $class;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    /**
     * Set the slug for Garage
     *
     * @return $this
     */
    public function setSlug(): static
    {
        if ($this->getSettingBrand() === null) {
            throw new RuntimeException('La Brand is not trouvé pour le Model :: ' .  $this->getModel());
        }

        $brand      = $this->getSettingBrand()->getName();
        $slugger    = new AsciiSlugger();
        $this->slug = $slugger->slug($brand)->lower() . '-' . $slugger->slug($this->getModel())->lower();

        return $this;
    }

    public function getUuid(): ?string
    {
        return $this->uuid;
    }

    public function setUuid(?string $uuid = null): static
    {
        if ($uuid !== null) {
            $this->uuid = $uuid;
        } else {
            $this->uuid = Uuid::v7()->toString();
        }

        return $this;
    }

    public function getAmount(): GarageBalanceAmount
    {
        return $this->amount;
    }

    public function setAmount(?GarageBalanceAmount $amount): static
    {
        // unset the owning side of the relation if necessary
        if ($amount === null && $this->amount !== null) {
            $this->amount->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($amount !== null && $amount->getGarage() !== $this) {
            $amount->setGarage($this);
        }

        $this->amount = $amount;

        return $this;
    }

    public function getDue(): GarageBalanceDue
    {
        return $this->due;
    }

    public function setDue(?GarageBalanceDue $due): static
    {
        // unset the owning side of the relation if necessary
        if ($due === null && $this->due !== null) {
            $this->due->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($due !== null && $due->getGarage() !== $this) {
            $due->setGarage($this);
        }

        $this->due = $due;

        return $this;
    }

    public function getPaid(): GarageBalancePaid
    {
        return $this->paid;
    }

    public function setPaid(?GarageBalancePaid $paid): static
    {
        // unset the owning side of the relation if necessary
        if ($paid === null && $this->paid !== null) {
            $this->paid->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($paid !== null && $paid->getGarage() !== $this) {
            $paid->setGarage($this);
        }

        $this->paid = $paid;

        return $this;
    }

    public function getBlueprint(): GarageBlueprint
    {
        return $this->blueprint;
    }

    public function setBlueprint(?GarageBlueprint $blueprint): static
    {
        // unset the owning side of the relation if necessary
        if ($blueprint === null && $this->blueprint !== null) {
            $this->blueprint->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($blueprint !== null && $blueprint->getGarage() !== $this) {
            $blueprint->setGarage($this);
        }

        $this->blueprint = $blueprint;

        return $this;
    }

    public function getGauntletRate(): GarageGauntletRate
    {
        return $this->gauntletRate;
    }

    public function setGauntletRate(?GarageGauntletRate $gauntletRate): static
    {
        // unset the owning side of the relation if necessary
        if ($gauntletRate === null && $this->gauntletRate !== null) {
            $this->gauntletRate->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($gauntletRate !== null && $gauntletRate->getGarage() !== $this) {
            $gauntletRate->setGarage($this);
        }

        $this->gauntletRate = $gauntletRate;

        return $this;
    }

    public function getProgress(): GarageProgress
    {
        return $this->progress;
    }

    public function setProgress(?GarageProgress $progress): static
    {
        // unset the owning side of the relation if necessary
        if ($progress === null && $this->progress !== null) {
            $this->progress->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($progress !== null && $progress->getGarage() !== $this) {
            $progress->setGarage($this);
        }

        $this->progress = $progress;

        return $this;
    }

    public function getRank(): GarageRank
    {
        return $this->rank;
    }

    public function setRank(?GarageRank $rank): static
    {
        // unset the owning side of the relation if necessary
        if ($rank === null && $this->rank !== null) {
            $this->rank->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($rank !== null && $rank->getGarage() !== $this) {
            $rank->setGarage($this);
        }

        $this->rank = $rank;

        return $this;
    }

    public function getStatCurrent(): GarageStatCurrent
    {
        return $this->statCurrent;
    }

    public function setStatCurrent(?GarageStatCurrent $statCurrent): static
    {
        // unset the owning side of the relation if necessary
        if ($statCurrent === null && $this->statCurrent !== null) {
            $this->statCurrent->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($statCurrent !== null && $statCurrent->getGarage() !== $this) {
            $statCurrent->setGarage($this);
        }

        $this->statCurrent = $statCurrent;

        return $this;
    }

    public function getStatMax(): GarageStatMax
    {
        return $this->statMax;
    }

    public function setStatMax(?GarageStatMax $statMax): static
    {
        // unset the owning side of the relation if necessary
        if ($statMax === null && $this->statMax !== null) {
            $this->statMax->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($statMax !== null && $statMax->getGarage() !== $this) {
            $statMax->setGarage($this);
        }

        $this->statMax = $statMax;

        return $this;
    }

    public function getStatMin(): GarageStatMin
    {
        return $this->statMin;
    }

    public function setStatMin(?GarageStatMin $statMin): static
    {
        // unset the owning side of the relation if necessary
        if ($statMin === null && $this->statMin !== null) {
            $this->statMin->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($statMin !== null && $statMin->getGarage() !== $this) {
            $statMin->setGarage($this);
        }

        $this->statMin = $statMin;

        return $this;
    }

    public function getStatus(): GarageStatus
    {
        return $this->status;
    }

    public function setStatus(?GarageStatus $status): static
    {
        // unset the owning side of the relation if necessary
        if ($status === null && $this->status !== null) {
            $this->status->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($status !== null && $status->getGarage() !== $this) {
            $status->setGarage($this);
        }

        $this->status = $status;

        return $this;
    }

    public function getUpgrade(): GarageUpgrade
    {
        return $this->upgrade;
    }

    public function setUpgrade(?GarageUpgrade $upgrade): static
    {
        // unset the owning side of the relation if necessary
        if ($upgrade === null && $this->upgrade !== null) {
            $this->upgrade->setGarage(null);
        }

        // set the owning side of the relation if necessary
        if ($upgrade !== null && $upgrade->getGarage() !== $this) {
            $upgrade->setGarage($this);
        }

        $this->upgrade = $upgrade;

        return $this;
    }

    public function getPatternBlueprint(): PatternBlueprint
    {
        return $this->patternBlueprint;
    }

    public function setPatternBlueprint(?PatternBlueprint $patternBlueprint): static
    {
        $this->patternBlueprint = $patternBlueprint;

        return $this;
    }

    public function getPatternCost(): PatternCost
    {
        return $this->patternCost;
    }

    public function setPatternCost(?PatternCost $patternCost): static
    {
        $this->patternCost = $patternCost;

        return $this;
    }

    public function getPatternUpgrade(): PatternUpgrade
    {
        return $this->patternUpgrade;
    }

    public function setPatternUpgrade(?PatternUpgrade $patternUpgrade): static
    {
        $this->patternUpgrade = $patternUpgrade;

        return $this;
    }

    public function getSettingBrand(): ?SettingBrand
    {
        return $this->settingBrand;
    }

    public function setSettingBrand(?SettingBrand $settingBrand): static
    {
        $this->settingBrand = $settingBrand;

        return $this;
    }

    /**
     * @param LifecycleEventArgs $args
     * @return void
     */
    #[ORM\PrePersist]
    public function prePersist(LifecycleEventArgs $args): void
    {
        if ($args->getObject() instanceof self) {
            $args->getObject()->setSlug();
        }
    }

    /**
     * @param LifecycleEventArgs $args
     * @return void
     */
    #[ORM\PreUpdate]
    public function preUpdate(LifecycleEventArgs $args): void
    {
        $args->getObject()->setSlug();
    }
}
