<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PatternBlueprintRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PatternBlueprintRepository::class)]
#[ORM\Table(name: 'pattern_blueprint')]
#[ORM\Index(name: 'pattern_blueprint_idx', columns: ['slug'])]
#[ORM\HasLifecycleCallbacks]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: true)]
class PatternBlueprint
{
    use TimestampableEntity, SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(nullable: true, options: ['unsigned' => true])]
    #[Assert\Type(type: ['integer'])]
    #[Groups(['index'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: false, options: ['default' => 0, 'unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Range(min: 0, max: 99)]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private int $star1 = 0;

    #[ORM\Column(type: Types::SMALLINT, nullable: false, options: ['default' => 0, 'unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Range(min: 0, max: 99)]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private int $star2 = 0;

    #[ORM\Column(type: Types::SMALLINT, nullable: false, options: ['default' => 0, 'unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Range(min: 0, max: 99)]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private int $star3 = 0;

    #[ORM\Column(type: Types::SMALLINT, nullable: true, options: ['unsigned' => true])]
    #[Assert\Type(type: ['integer', 'null'])]
    #[Groups(['index', 'migration'])]
    private ?int $star4 = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true, options: ['unsigned' => true])]
    #[Assert\Type(type: ['integer', 'null'])]
    #[Groups(['index', 'migration'])]
    private ?int $star5 = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true, options: ['unsigned' => true])]
    #[Assert\Type(type: ['integer', 'null'])]
    #[Groups(['index', 'migration'])]
    private ?int $star6 = null;

    #[ORM\Column(type: Types::SMALLINT, nullable: true, options: ['unsigned' => true])]
    #[Assert\Type(type: ['integer'])]
    #[Groups(['index', 'migration'])]
    private ?int $total = null;

    #[ORM\Column(type: Types::STRING, length: 64, unique: true, nullable: false)]
    #[Assert\Length(min: 1, max: 64)]
    #[Assert\Type(type: 'string')]
    #[Groups(['index', 'migration'])]
    private string $slug;

    /** @var Collection<int, GarageApp> */
    #[ORM\OneToMany(targetEntity: GarageApp::class, mappedBy: 'patternBlueprint', fetch: 'EXTRA_LAZY')]
    private Collection $garage;

    public function __construct()
    {
        $this->garage = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getSlug();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStar1(): ?int
    {
        return $this->star1;
    }

    public function setStar1(int $star1): static
    {
        $this->star1 = $star1;

        return $this;
    }

    public function getStar2(): ?int
    {
        return $this->star2;
    }

    public function setStar2(int $star2): static
    {
        $this->star2 = $star2;

        return $this;
    }

    public function getStar3(): ?int
    {
        return $this->star3;
    }

    public function setStar3(int $star3): static
    {
        $this->star3 = $star3;

        return $this;
    }

    public function getStar4(): ?int
    {
        return $this->star4;
    }

    public function setStar4(?int $star4): static
    {
        $this->star4 = $star4;

        return $this;
    }

    public function getStar5(): ?int
    {
        return $this->star5;
    }

    public function setStar5(?int $star5): static
    {
        $this->star5 = $star5;

        return $this;
    }

    public function getStar6(): ?int
    {
        return $this->star6;
    }

    public function setStar6(?int $star6): static
    {
        $this->star6 = $star6;

        return $this;
    }

    public function getTotal(): ?int
    {
        return $this->total;
    }

    public function setTotal(): static
    {
        $this->total = ($this->getStar1() + $this->getStar2() + $this->getStar3() + $this->getStar4() + $this->getStar5() + $this->getStar6());

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(): static
    {
        $this->slug =
            str_pad((string) $this->getStar1(), 2, '0', STR_PAD_LEFT).'-'.
            str_pad((string) $this->getStar2(), 2, '0', STR_PAD_LEFT).'-'.
            str_pad((string) $this->getStar3(), 2, '0', STR_PAD_LEFT).'-'.
            str_pad((string) $this->getStar4(), 2, '0', STR_PAD_LEFT).'-'.
            str_pad((string) $this->getStar5(), 2, '0', STR_PAD_LEFT).'-'.
            str_pad((string) $this->getStar6(), 2, '0', STR_PAD_LEFT).'|'.
            strtolower(str_pad((string) $this->getTotal(), 3, '0', STR_PAD_LEFT))
        ;

        return $this;
    }

    /**
     * @return Collection<int, GarageApp>
     */
    public function getGarage(): Collection
    {
        return $this->garage;
    }

    public function addGarage(GarageApp $garage): static
    {
        if (!$this->garage->contains($garage)) {
            $this->garage->add($garage);
            $garage->setPatternBlueprint($this);
        }

        return $this;
    }

    public function removeGarage(GarageApp $garage): static
    {
        if ($this->garage->removeElement($garage)) {
            // set the owning side to null (unless already changed)
            if ($garage->getPatternBlueprint() === $this) {
                $garage->setPatternBlueprint(null);
            }
        }

        return $this;
    }

    /**
     * @param LifecycleEventArgs $args
     * @return void
     */
    #[ORM\PrePersist]
    public function prePersist(LifecycleEventArgs $args): void
    {
        $args->getObject()->setTotal();
        $args->getObject()->setSlug();
    }

    /**
     * @param LifecycleEventArgs $args
     * @return void
     */
    #[ORM\PostUpdate]
    public function postUpdate(LifecycleEventArgs $args): void
    {
        $args->getObject()->setTotal();
        $args->getObjectManager()->flush();
    }
}
