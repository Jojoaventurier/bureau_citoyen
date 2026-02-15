<?php

namespace App\Entity;

use App\Repository\IndividualVoteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: IndividualVoteRepository::class)]
class IndividualVote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $choice = null;

    #[ORM\ManyToOne(inversedBy: 'individualVotes')]
    private ?Scrutin $scrutin = null;

    #[ORM\ManyToOne(inversedBy: 'individualVotes')]
    private ?Actor $actor = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getChoice(): ?string
    {
        return $this->choice;
    }

    public function setChoice(?string $choice): static
    {
        $this->choice = $choice;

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

    public function getActor(): ?Actor
    {
        return $this->actor;
    }

    public function setActor(?Actor $actor): static
    {
        $this->actor = $actor;

        return $this;
    }
}
