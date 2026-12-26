```php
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
//    #[Assert\Length(min: 1, max: 1)]
    #[Groups(['index', 'migration'])]
    private SettingClass $class;

    #[ORM\Column(type: Types::STRING, length: 255, unique: true, nullable: false)]
    #[Assert\Length(min: 1, max: 255)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Type(type: 'string')]
    #[Groups(['index', 'migration'])]
    private string $slug;

    #[ORM\OneToOne(targetEntity: GarageBalanceAmount::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageBalanceAmount $amount;

    #[ORM\OneToOne(targetEntity: GarageBalanceDue::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageBalanceDue $due;

    #[ORM\OneToOne(targetEntity: GarageBalancePaid::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageBalancePaid $paid;

    #[ORM\OneToOne(targetEntity: GarageBlueprint::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageBlueprint $blueprint;

    #[ORM\OneToOne(targetEntity: GarageGauntletRate::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageGauntletRate $gauntletRate;

    #[ORM\OneToOne(targetEntity: GarageProgress::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageProgress $progress;

    #[ORM\OneToOne(targetEntity: GarageRank::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageRank $rank;

    #[ORM\OneToOne(targetEntity: GarageStatCurrent::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageStatCurrent $statCurrent;

    #[ORM\OneToOne(targetEntity: GarageStatMax::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageStatMax $statMax;

    #[ORM\OneToOne(targetEntity: GarageStatMin::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageStatMin $statMin;

    #[ORM\OneToOne(targetEntity: GarageStatus::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'sheet'])]
    private GarageStatus $status;

    #[ORM\OneToOne(targetEntity: GarageUpgrade::class, mappedBy: 'garage', cascade: ['persist'], orphanRemoval: true)]
    #[Groups(['index', 'migration'])]
    private GarageUpgrade $upgrade;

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

```