<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\RaceModeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RaceModeRepository::class)]
#[ORM\Table(name: 'race_mode')]
#[ORM\Index(name: 'race_mode_idx', columns: ['slug'])]
#[ORM\HasLifecycleCallbacks]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: true)]
class RaceMode
{
    use TimestampableEntity, SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(nullable: true, options: ['unsigned' => true])]
    #[Assert\PositiveOrZero]
    #[Assert\Type(type: ['integer'])]
    #[Groups(['index'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 32, unique:true, nullable:false)]
    #[Assert\Length(min: 1, max: 32)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\Type(type: 'string')]
    #[Groups(['index', 'migration'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::STRING, length: 32, unique: true, nullable:false)]
    #[Assert\Length(min: 1, max: 32)]
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Type(type: 'string')]
    #[Gedmo\Slug(fields: ['name'], separator: '-')]
    #[Groups(['index', 'migration'])]
    private string $slug;

    #[ORM\OneToMany(targetEntity: RaceApp::class, mappedBy: 'mode', orphanRemoval: true)]
    private Collection $race;

    public function __construct()
    {
        $this->race = new ArrayCollection();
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
            $race->setMode($this);
        }

        return $this;
    }

    public function removeRace(RaceApp $race): static
    {
        if ($this->race->removeElement($race)) {
            // set the owning side to null (unless already changed)
            if ($race->getMode() === $this) {
                $race->setMode(null);
            }
        }

        return $this;
    }
}
