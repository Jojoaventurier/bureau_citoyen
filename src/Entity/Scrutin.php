<?php

namespace App\Entity;

use App\Repository\ScrutinRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ScrutinRepository::class)]
class Scrutin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $officialTitle = null;

    #[ORM\Column(nullable: true)]
    private ?int $number = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    // --- Statistiques de synthèse ---

    #[ORM\Column(nullable: true)]
    private ?int $totalFor = null;

    #[ORM\Column(nullable: true)]
    private ?int $totalAgainst = null;

    #[ORM\Column(nullable: true)]
    private ?int $totalAbstain = null;

    #[ORM\Column(nullable: true)]
    private ?int $suffragesExprimes = null;

    // --- Infos Politiques ---

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $result = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $typeVote = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $demandeur = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $externalId = null;

    // --- Relations ---

    /**
     * @var Collection<int, GroupVote>
     */
    #[ORM\OneToMany(targetEntity: GroupVote::class, mappedBy: 'scrutin')]
    private Collection $groupVotes;

    /**
     * @var Collection<int, IndividualVote>
     */
    #[ORM\OneToMany(targetEntity: IndividualVote::class, mappedBy: 'scrutin')]
    private Collection $individualVotes;

    public function __construct()
    {
        $this->groupVotes = new ArrayCollection();
        $this->individualVotes = new ArrayCollection();
    }

    // --- GETTERS & SETTERS existants ---

    public function getId(): ?int { return $this->id; }

    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; return $this; }

    public function getOfficialTitle(): ?string { return $this->officialTitle; }
    public function setOfficialTitle(string $officialTitle): static { $this->officialTitle = $officialTitle; return $this; }

    public function getNumber(): ?int { return $this->number; }
    public function setNumber(?int $number): static { $this->number = $number; return $this; }

    public function getDate(): ?\DateTimeImmutable { return $this->date; }
    public function setDate(\DateTimeImmutable $date): static { $this->date = $date; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getTotalFor(): ?int { return $this->totalFor; }
    public function setTotalFor(?int $totalFor): static { $this->totalFor = $totalFor; return $this; }

    public function getTotalAgainst(): ?int { return $this->totalAgainst; }
    public function setTotalAgainst(?int $totalAgainst): static { $this->totalAgainst = $totalAgainst; return $this; }

    public function getTotalAbstain(): ?int { return $this->totalAbstain; }
    public function setTotalAbstain(?int $totalAbstain): static { $this->totalAbstain = $totalAbstain; return $this; }

    // --- NOUVEAUX GETTERS & SETTERS ---

    public function getSuffragesExprimes(): ?int { return $this->suffragesExprimes; }
    public function setSuffragesExprimes(?int $suffragesExprimes): static { $this->suffragesExprimes = $suffragesExprimes; return $this; }

    public function getTypeVote(): ?string { return $this->typeVote; }
    public function setTypeVote(?string $typeVote): static { $this->typeVote = $typeVote; return $this; }

    public function getDemandeur(): ?string { return $this->demandeur; }
    public function setDemandeur(?string $demandeur): static { $this->demandeur = $demandeur; return $this; }

    public function getResult(): ?string { return $this->result; }
    public function setResult(?string $result): static { $this->result = $result; return $this; }

    public function getExternalId(): ?string { return $this->externalId; }
    public function setExternalId(?string $externalId): static { $this->externalId = $externalId; return $this; }

    /**
     * @return Collection<int, GroupVote>
     */
    public function getGroupVotes(): Collection { return $this->groupVotes; }

    public function addGroupVote(GroupVote $groupVote): static
    {
        if (!$this->groupVotes->contains($groupVote)) {
            $this->groupVotes->add($groupVote);
            $groupVote->setScrutin($this);
        }
        return $this;
    }

    public function removeGroupVote(GroupVote $groupVote): static
    {
        if ($this->groupVotes->removeElement($groupVote)) {
            if ($groupVote->getScrutin() === $this) {
                $groupVote->setScrutin(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, IndividualVote>
     */
    public function getIndividualVotes(): Collection { return $this->individualVotes; }

    public function addIndividualVote(IndividualVote $individualVote): static
    {
        if (!$this->individualVotes->contains($individualVote)) {
            $this->individualVotes->add($individualVote);
            $individualVote->setScrutin($this);
        }
        return $this;
    }

    public function removeIndividualVote(IndividualVote $individualVote): static
    {
        if ($this->individualVotes->removeElement($individualVote)) {
            if ($individualVote->getScrutin() === $this) {
                $individualVote->setScrutin(null);
            }
        }
        return $this;
    }
}