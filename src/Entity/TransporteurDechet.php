<?php

namespace App\Entity;

use App\Repository\TransporteurDechetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TransporteurDechetRepository::class)]
class TransporteurDechet extends User
{
    #[ORM\Column(length: 255)]
    private ?string $numeroMatriculeCamion = null;

    #[ORM\Column(length: 255)]
    private ?string $typeVehicule = null;

    #[ORM\Column]
    private ?float $capaciteTransport = null;

    #[ORM\Column(length: 255)]
    private ?string $zoneCouverture = null;

    #[ORM\OneToMany(mappedBy: "transporteur", targetEntity: Dechet::class)]
    private Collection $dechetsTransportes;

    #[ORM\OneToMany(mappedBy: "transporteur", targetEntity: PointRecyclage::class)]
    private Collection $pointsDesservis;

    public function __construct()
    {
        parent::__construct();
        $this->dechetsTransportes = new ArrayCollection();
        $this->pointsDesservis = new ArrayCollection();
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

    /**
     * @return Collection<int, Dechet>
     */
    public function getDechetsTransportes(): Collection
    {
        return $this->dechetsTransportes;
    }

    public function addDechetTransporte(Dechet $dechetTransporte): static
    {
        if (!$this->dechetsTransportes->contains($dechetTransporte)) {
            $this->dechetsTransportes->add($dechetTransporte);
            $dechetTransporte->setTransporteur($this);
        }

        return $this;
    }

    public function removeDechetTransporte(Dechet $dechetTransporte): static
    {
        if ($this->dechetsTransportes->removeElement($dechetTransporte)) {
            // set the owning side to null (unless already changed)
            if ($dechetTransporte->getTransporteur() === $this) {
                $dechetTransporte->setTransporteur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, PointRecyclage>
     */
    public function getPointsDesservis(): Collection
    {
        return $this->pointsDesservis;
    }

    public function addPointsDesservi(PointRecyclage $pointsDesservi): static
    {
        if (!$this->pointsDesservis->contains($pointsDesservi)) {
            $this->pointsDesservis->add($pointsDesservi);
            $pointsDesservi->setTransporteur($this);
        }

        return $this;
    }

    public function removePointsDesservi(PointRecyclage $pointsDesservi): static
    {
        if ($this->pointsDesservis->removeElement($pointsDesservi)) {
            // set the owning side to null (unless already changed)
            if ($pointsDesservi->getTransporteur() === $this) {
                $pointsDesservi->setTransporteur(null);
            }
        }

        return $this;
    }
}