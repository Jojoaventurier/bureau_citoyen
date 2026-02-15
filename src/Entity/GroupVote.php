<?php

namespace App\Entity;

use App\Repository\GroupVoteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GroupVoteRepository::class)]
class GroupVote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $countFor = null;

    #[ORM\Column(nullable: true)]
    private ?int $countAgainst = null;

    #[ORM\Column(nullable: true)]
    private ?int $countAbstain = null;

    #[ORM\ManyToOne(inversedBy: 'groupVotes')]
    private ?Scrutin $scrutin = null;

    #[ORM\ManyToOne(inversedBy: 'groupVotes')]
    private ?PoliticalParty $politicalParty = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCountFor(): ?int
    {
        return $this->countFor;
    }

    public function setCountFor(?int $countFor): static
    {
        $this->countFor = $countFor;

        return $this;
    }

    public function getCountAgainst(): ?int
    {
        return $this->countAgainst;
    }

    public function setCountAgainst(?int $countAgainst): static
    {
        $this->countAgainst = $countAgainst;

        return $this;
    }

    public function getCountAbstain(): ?int
    {
        return $this->countAbstain;
    }

    public function setCountAbstain(?int $countAbstain): static
    {
        $this->countAbstain = $countAbstain;

        return $this;
    }

    public function getScrutin(): ?Scrutin
    {
        return $this->scrutin;
    }

    public function setScrutin(?Scrutin $scrutin): static
    {
        $this->scrutin = $scrutin;

        return $this;
    }

    public function getPoliticalParty(): ?PoliticalParty
    {
        return $this->politicalParty;
    }

    public function setPoliticalParty(?PoliticalParty $politicalParty): static
    {
        $this->politicalParty = $politicalParty;

        return $this;
    }
}
