<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\RaceTimeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RaceTimeRepository::class)]
#[ORM\Table(name: 'race_time')]
#[ORM\Index(name: 'race_time_idx', columns: ['value'])]
#[ORM\HasLifecycleCallbacks]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: true)]
class RaceTime
{
    use TimestampableEntity, SoftDeleteableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(nullable: true, options: ['unsigned' => true])]
    #[Assert\PositiveOrZero]
    #[Assert\Type(type: ['integer'])]
    #[Groups(['index'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::SMALLINT, unique:true, nullable:false, options: ['unsigned' => true])]
    #[Assert\NotBlank(message: '{{ label }} Must Be Not Blank')]
    #[Assert\NotNull(message: '{{ label }} Must Be Not Null')]
    #[Assert\PositiveOrZero]
    #[Assert\Range(min: 0, max: 300)]
    #[Assert\Type(type: 'integer')]
    #[Groups(['index', 'migration'])]
    private ?int $value = null;

    #[ORM\OneToMany(targetEntity: RaceApp::class, mappedBy: 'time', orphanRemoval: true)]
    private Collection $race;

    public function __construct()
    {
        $this->race = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string) $this->getValue();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getValue(): ?int
    {
        return $this->value;
    }

    public function setValue(int $value): static
    {
        $this->value = $value;

        return $this;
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
            $race->setTime($this);
        }

        return $this;
    }

    public function removeRace(RaceApp $race): static
    {
        if ($this->race->removeElement($race)) {
            // set the owning side to null (unless already changed)
            if ($race->getTime() === $this) {
                $race->setTime(null);
            }
        }

        return $this;
    }
}
