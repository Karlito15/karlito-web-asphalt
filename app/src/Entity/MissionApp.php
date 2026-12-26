<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\MissionAppRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MissionAppRepository::class)]
#[ORM\Table(name: 'mission_app')]
#[ORM\Index(name: 'mission_app_idx', columns: ['id'])]
#[ORM\HasLifecycleCallbacks]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: true)]
class MissionApp
{
    use TimestampableEntity, SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(nullable: true, options: ['unsigned' => true])]
    #[Assert\PositiveOrZero]
    #[Assert\Type(type: ['integer'])]
    #[Groups(['index'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: false, options: ['unsigned' => true])]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private ?int $week = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $class = null;

    #[ORM\Column(type: Types::JSON, nullable:true)]
    #[Groups(['index', 'migration'])]
    private ?array $region = null;

    #[ORM\Column(type: Types::JSON, nullable:true)]
    #[Groups(['index', 'migration'])]
    private ?array $track = null;

    #[ORM\Column(type: Types::STRING, length: 64, nullable:true)]
    #[Assert\Length(max: 64)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Type(type: 'string')]
    #[Groups(['index', 'migration'])]
    private ?string $brand = null;

    #[ORM\Column(type: Types::STRING, length: 32, nullable:true)]
    #[Assert\Length(max: 32)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Type(type: 'string')]
    #[Groups(['index', 'migration'])]
    private ?string $description = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: false, options: ['unsigned' => true])]
    #[Groups(['index', 'migration'])]
    private ?int $success = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: false, options: ['unsigned' => true])]
    #[Groups(['index', 'migration'])]
    private ?int $target = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: false, options: ['unsigned' => true])]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private ?int $points = null;

    #[ORM\Column]
    private ?bool $isFinished = null;

    #[ORM\ManyToOne(fetch: 'EAGER', inversedBy: 'mission')]
    #[ORM\JoinColumn(name: "task_id", referencedColumnName: "id", unique: false, nullable: false)]
    #[Assert\Type(SettingTask::class)]
    private SettingTask $settingTask;

    #[ORM\ManyToOne(fetch: 'EAGER', inversedBy: 'mission')]
    #[ORM\JoinColumn(name: "type_id", referencedColumnName: "id", unique: false, nullable: false)]
    #[Assert\Type(SettingType::class)]
    private SettingType $settingType;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWeek(): ?int
    {
        return $this->week;
    }

    public function setWeek(int $week): static
    {
        $this->week = $week;

        return $this;
    }

    public function getClass(): ?array
    {
        return $this->class;
    }

    public function setClass(array $class): static
    {
        $this->class = $class;

        return $this;
    }

    public function getRegion(): ?array
    {
        return $this->region;
    }

    public function setRegion(?array $region): static
    {
        $this->region = $region;

        return $this;
    }

    public function getTrack(): ?array
    {
        return $this->track;
    }

    public function setTrack(?array $track): static
    {
        $this->track = $track;

        return $this;
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(?string $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getSuccess(): ?int
    {
        return $this->success;
    }

    public function setSuccess(int $success): static
    {
        $this->success = $success;

        return $this;
    }

    public function getTarget(): ?int
    {
        return $this->target;
    }

    public function setTarget(int $target): static
    {
        $this->target = $target;

        return $this;
    }

    public function getPoints(): ?int
    {
        return $this->points;
    }

    public function setPoints(int $points): static
    {
        $this->points = $points;

        return $this;
    }

    public function isFinished(): ?bool
    {
        return $this->isFinished;
    }

    public function setIsFinished(bool $isFinished): static
    {
        $this->isFinished = $isFinished;

        return $this;
    }

    public function getTask(): ?SettingTask
    {
        return $this->settingTask;
    }

    public function setTask(?SettingTask $task): static
    {
        $this->settingTask = $task;

        return $this;
    }

    public function getType(): ?SettingType
    {
        return $this->settingType;
    }

    public function setType(?SettingType $type): static
    {
        $this->settingType = $type;

        return $this;
    }
}
