<?php

namespace App\Entity;

use App\Repository\ActorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ActorRepository::class)]
class Actor
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $birthDate = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $biography = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    /**
     * @var Collection<int, IndividualVote>
     */
    #[ORM\OneToMany(targetEntity: IndividualVote::class, mappedBy: 'actor')]
    private Collection $individualVotes;

    /**
     * @var Collection<int, Mandate>
     */
    #[ORM\OneToMany(targetEntity: Mandate::class, mappedBy: 'actor')]
    private Collection $mandates;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $parliamentaryId = null;

    public function __construct()
    {
        $this->individualVotes = new ArrayCollection();
        $this->mandates = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    public function getBirthDate(): ?\DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTimeImmutable $birthDate): static
    {
        $this->birthDate = $birthDate;

        return $this;
    }

    public function getBiography(): ?string
    {
        return $this->biography;
    }

    public function setBiography(?string $biography): static
    {
        $this->biography = $biography;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * @return Collection<int, IndividualVote>
     */
    public function getIndividualVotes(): Collection
    {
        return $this->individualVotes;
    }

    public function addIndividualVote(IndividualVote $individualVote): static
    {
        if (!$this->individualVotes->contains($individualVote)) {
            $this->individualVotes->add($individualVote);
            $individualVote->setActor($this);
        }

        return $this;
    }

    public function removeIndividualVote(IndividualVote $individualVote): static
    {
        if ($this->individualVotes->removeElement($individualVote)) {
            // set the owning side to null (unless already changed)
            if ($individualVote->getActor() === $this) {
                $individualVote->setActor(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Mandate>
     */
    public function getMandates(): Collection
    {
        return $this->mandates;
    }

    public function addMandate(Mandate $mandate): static
    {
        if (!$this->mandates->contains($mandate)) {
            $this->mandates->add($mandate);
            $mandate->setActor($this);
        }

        return $this;
    }

    public function removeMandate(Mandate $mandate): static
    {
        if ($this->mandates->removeElement($mandate)) {
            // set the owning side to null (unless already changed)
            if ($mandate->getActor() === $this) {
                $mandate->setActor(null);
            }
        }

        return $this;
    }

    public function getParliamentaryId(): ?string
    {
        return $this->parliamentaryId;
    }

    public function setParliamentaryId(?string $parliamentaryId): static
    {
        $this->parliamentaryId = $parliamentaryId;

        return $this;
    }

    public function __toString()
    {
        $fullName = $this->firstName . ' ' . $this->lastName;
        return $fullName;
    }
}
