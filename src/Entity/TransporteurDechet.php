<?php

namespace App\Entity;

use App\Repository\TransporteurDechetRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TransporteurDechetRepository::class)]
class TransporteurDechet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $numeroMatriculeCamion = null;

    #[ORM\Column(length: 255)]
    private ?string $typeVehicule = null;

    #[ORM\Column]
    private ?float $capaciteTransport = null;

    #[ORM\Column(length: 255)]
    private ?string $zoneCouverture = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroMatriculeCamion(): ?string
    {
        return $this->numeroMatriculeCamion;
    }

    public function setNumeroMatriculeCamion(string $numeroMatriculeCamion): static
    {
        $this->numeroMatriculeCamion = $numeroMatriculeCamion;

        return $this;
    }

    public function getTypeVehicule(): ?string
    {
        return $this->typeVehicule;
    }

    public function setTypeVehicule(string $typeVehicule): static
    {
        $this->typeVehicule = $typeVehicule;

        return $this;
    }

    public function getCapaciteTransport(): ?float
    {
        return $this->capaciteTransport;
    }

    public function setCapaciteTransport(float $capaciteTransport): static
    {
        $this->capaciteTransport = $capaciteTransport;

        return $this;
    }

    public function getZoneCouverture(): ?string
    {
        return $this->zoneCouverture;
    }

    public function setZoneCouverture(string $zoneCouverture): static
    {
        $this->zoneCouverture = $zoneCouverture;

        return $this;
    }
}
