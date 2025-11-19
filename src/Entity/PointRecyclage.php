<?php

namespace App\Entity;

use App\Repository\PointRecyclageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PointRecyclageRepository::class)]
class PointRecyclage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $idPoint = null;

    #[ORM\Column(length: 225)]
    private ?string $nomPoint = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column]
    private ?float $capaciteMax = null;

    #[ORM\Column]
    private ?float $capaciteActuelle = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdPoint(): ?int
    {
        return $this->idPoint;
    }

    public function setIdPoint(int $idPoint): static
    {
        $this->idPoint = $idPoint;

        return $this;
    }

    public function getNomPoint(): ?string
    {
        return $this->nomPoint;
    }

    public function setNomPoint(string $nomPoint): static
    {
        $this->nomPoint = $nomPoint;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getCapaciteMax(): ?float
    {
        return $this->capaciteMax;
    }

    public function setCapaciteMax(float $capaciteMax): static
    {
        $this->capaciteMax = $capaciteMax;

        return $this;
    }

    public function getCapaciteActuelle(): ?float
    {
        return $this->capaciteActuelle;
    }

    public function setCapaciteActuelle(float $capaciteActuelle): static
    {
        $this->capaciteActuelle = $capaciteActuelle;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }
}
