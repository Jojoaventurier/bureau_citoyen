<?php

namespace App\Entity;

use App\Repository\PoliticalPartyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PoliticalPartyRepository::class)]
class PoliticalParty
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $acronym = null;

    #[ORM\Column(length: 7, nullable: true)]
    private ?string $colorCode = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $logo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $orientation = null;

    #[ORM\Column(nullable: true)]
    private ?int $positionIndex = null;

    /**
     * @var Collection<int, GroupVote>
     */
    #[ORM\OneToMany(targetEntity: GroupVote::class, mappedBy: 'politicalParty')]
    private Collection $groupVotes;

    /**
     * @var Collection<int, Mandate>
     */
    #[ORM\OneToMany(targetEntity: Mandate::class, mappedBy: 'politicalParty')]
    private Collection $mandates;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $organeRef = null;

    public function __construct()
    {
        $this->groupVotes = new ArrayCollection();
        $this->mandates = new ArrayCollection();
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

    public function getAcronym(): ?string
    {
        return $this->acronym;
    }

    public function setAcronym(?string $acronym): static
    {
        $this->acronym = $acronym;

        return $this;
    }

    public function getColorCode(): ?string
    {
        return $this->colorCode;
    }

    public function setColorCode(?string $colorCode): static
    {
        $this->colorCode = $colorCode;

        return $this;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): static
    {
        $this->logo = $logo;

        return $this;
    }

    public function getOrientation(): ?string
    {
        return $this->orientation;
    }

    public function setOrientation(?string $orientation): static
    {
        $this->orientation = $orientation;

        return $this;
    }

    public function getPositionIndex(): ?int
    {
        return $this->positionIndex;
    }

    public function setPositionIndex(?int $positionIndex): static
    {
        $this->positionIndex = $positionIndex;

        return $this;
    }

    /**
     * @return Collection<int, GroupVote>
     */
    public function getGroupVotes(): Collection
    {
        return $this->groupVotes;
    }

    public function addGroupVote(GroupVote $groupVote): static
    {
        if (!$this->groupVotes->contains($groupVote)) {
            $this->groupVotes->add($groupVote);
            $groupVote->setPoliticalParty($this);
        }

        return $this;
    }

    public function removeGroupVote(GroupVote $groupVote): static
    {
        if ($this->groupVotes->removeElement($groupVote)) {
            // set the owning side to null (unless already changed)
            if ($groupVote->getPoliticalParty() === $this) {
                $groupVote->setPoliticalParty(null);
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
            $mandate->setPoliticalParty($this);
        }

        return $this;
    }

    public function removeMandate(Mandate $mandate): static
    {
        if ($this->mandates->removeElement($mandate)) {
            // set the owning side to null (unless already changed)
            if ($mandate->getPoliticalParty() === $this) {
                $mandate->setPoliticalParty(null);
            }
        }

        return $this;
    }

    public function getOrganeRef(): ?string
    {
        return $this->organeRef;
    }

    public function setOrganeRef(?string $organeRef): static
    {
        $this->organeRef = $organeRef;

        return $this;
    }
}
