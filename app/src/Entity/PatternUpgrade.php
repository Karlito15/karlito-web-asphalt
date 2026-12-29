<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PatternUpgradeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PatternUpgradeRepository::class)]
#[ORM\Table(name: 'pattern_upgrade')]
#[ORM\Index(name: 'pattern_upgrade_idx', columns: ['slug'])]
#[ORM\HasLifecycleCallbacks]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: true)]
class PatternUpgrade
{
    use TimestampableEntity, SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 128, nullable: false)]
    #[Assert\Length(min: 1, max: 128)]
    #[Assert\NotBlank]
    #[Assert\NotNull]
    #[Assert\Type('string')]
    #[Groups(['index', 'migration'])]
    private string $name = '0';

    #[ORM\Column(type: Types::JSON)]
    private array $star1 = [];

    #[ORM\Column(type: Types::JSON)]
    private array $star2 = [];

    #[ORM\Column(type: Types::JSON)]
    private array $star3 = [];

    #[ORM\Column(type: Types::JSON)]
    private array $star4 = [];

    #[ORM\Column(type: Types::JSON)]
    private array $star5 = [];

    #[ORM\Column(type: Types::JSON)]
    private array $star6 = [];

    #[ORM\Column(type: Types::STRING, length: 128, unique: true, nullable: false)]
    #[Assert\Length(min: 1, max: 128)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Type(type: 'string')]
    #[Gedmo\Slug(fields: ['name'], updatable: true, unique: true, separator: '-', )]
    #[Groups(['index', 'migration'])]
    private string $slug;

    /** @var Collection<int, GarageApp> */
    #[ORM\OneToMany(targetEntity: GarageApp::class, mappedBy: 'patternUpgrade', fetch: 'EXTRA_LAZY')]
    private Collection $garage;

    public function __construct()
    {
        $this->garage = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getName();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getStar1(): array
    {
        return $this->star1;
    }

    public function setStar1(array $star1): static
    {
        $this->star1 = $star1;

        return $this;
    }

    public function getStar2(): array
    {
        return $this->star2;
    }

    public function setStar2(array $star2): static
    {
        $this->star2 = $star2;

        return $this;
    }

    public function getStar3(): array
    {
        return $this->star3;
    }

    public function setStar3(array $star3): static
    {
        $this->star3 = $star3;

        return $this;
    }

    public function getStar4(): array
    {
        return $this->star4;
    }

    public function setStar4(array $star4): static
    {
        $this->star4 = $star4;

        return $this;
    }

    public function getStar5(): array
    {
        return $this->star5;
    }

    public function setStar5(array $star5): static
    {
        $this->star5 = $star5;

        return $this;
    }

    public function getStar6(): array
    {
        return $this->star6;
    }

    public function setStar6(array $star6): static
    {
        $this->star6 = $star6;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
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
            $garage->setPatternUpgrade($this);
        }

        return $this;
    }

    public function removeGarage(GarageApp $garage): static
    {
        if ($this->garage->removeElement($garage)) {
            // set the owning side to null (unless already changed)
            if ($garage->getPatternUpgrade() === $this) {
                $garage->setPatternUpgrade(null);
            }
        }

        return $this;
    }
}
