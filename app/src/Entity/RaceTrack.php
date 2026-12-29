<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\RaceTrackRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RaceTrackRepository::class)]
#[ORM\Table(name: 'race_track')]
#[ORM\Index(name: 'race_track_idx', columns: ['slug'])]
#[ORM\HasLifecycleCallbacks]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: true)]
class RaceTrack
{
    use TimestampableEntity, SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(nullable: true, options: ['unsigned' => true])]
    #[Assert\PositiveOrZero]
    #[Assert\Type(type: ['integer'])]
    #[Groups(['index'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 64, unique:true, nullable:false)]
    #[Assert\Length(min: 1, max: 64)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\Type(type: 'string')]
    #[Groups(['index', 'migration'])]
    private ?string $nameEnglish = null;

    #[ORM\Column(type: Types::STRING, length: 64, unique:false, nullable:true)]
    #[Assert\Length(min: 1, max: 64)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Type(type: 'string')]
    #[Groups(['index', 'migration'])]
    private ?string $nameFrench = null;

    #[ORM\Column(type: Types::STRING, length: 64, unique:true, nullable:false)]
    #[Assert\Length(min: 1, max: 64)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Type(type: 'string')]
    #[Gedmo\Slug(fields: ['nameEnglish'], updatable: true, unique: true, separator: '-', )]
    #[Groups(['index', 'migration'])]
    private string $slug;

    #[ORM\ManyToOne(targetEntity: RaceRegion::class, cascade: ['persist'], inversedBy: 'track')]
    #[Assert\NotNull]
    #[Assert\Type(RaceRegion::class)]
    #[Groups(['index', 'migration'])]
    protected ?RaceRegion $region = null;

    #[ORM\OneToMany(targetEntity: RaceApp::class, mappedBy: 'track', orphanRemoval: true)]
    protected Collection $race;

    public function __construct()
    {
        $this->race = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getNameEnglish();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNameEnglish(): ?string
    {
        return $this->nameEnglish;
    }

    public function setNameEnglish(string $nameEnglish): static
    {
        $this->nameEnglish = $nameEnglish;

        return $this;
    }

    public function getNameFrench(): ?string
    {
        return $this->nameFrench;
    }

    public function setNameFrench(?string $nameFrench): static
    {
        $this->nameFrench = $nameFrench;

        return $this;
    }

    public function getRegion(): ?RaceRegion
    {
        return $this->region;
    }

    public function setRegion(?RaceRegion $region): static
    {
        $this->region = $region;

        return $this;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    /**
     * @return Collection<int, RaceApp>
     */
    public function getRace(): Collection
    {
        return $this->race;
    }

    public function addRace(RaceApp $race): static
    {
        if (!$this->race->contains($race)) {
            $this->race->add($race);
            $race->setTrack($this);
        }

        return $this;
    }

    public function removeRace(RaceApp $race): static
    {
        if ($this->race->removeElement($race)) {
            // set the owning side to null (unless already changed)
            if ($race->getTrack() === $this) {
                $race->setTrack(null);
            }
        }

        return $this;
    }
}
