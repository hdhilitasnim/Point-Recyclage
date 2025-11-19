<?php

namespace App\Entity;

use App\Repository\TypeContratRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeContratRepository::class)]
class TypeContrat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $idTypeContrat = null;

    #[ORM\Column(length: 255)]
    private ?string $libelle = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column]
    private ?\DateTime $dureedefaut = null;

    #[ORM\Column]
    private ?int $tarifDefaut = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdTypeContrat(): ?int
    {
        return $this->idTypeContrat;
    }

    public function setIdTypeContrat(int $idTypeContrat): static
    {
        $this->idTypeContrat = $idTypeContrat;

        return $this;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDureedefaut(): ?\DateTime
    {
        return $this->dureedefaut;
    }

    public function setDureedefaut(\DateTime $dureedefaut): static
    {
        $this->dureedefaut = $dureedefaut;

        return $this;
    }

    public function getTarifDefaut(): ?int
    {
        return $this->tarifDefaut;
    }

    public function setTarifDefaut(int $tarifDefaut): static
    {
        $this->tarifDefaut = $tarifDefaut;

        return $this;
    }
}
