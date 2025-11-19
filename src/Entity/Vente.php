<?php

namespace App\Entity;

use App\Repository\VenteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VenteRepository::class)]
class Vente
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $idVente = null;

    #[ORM\Column]
    private ?\DateTime $dateVente = null;

    #[ORM\Column(length: 255)]
    private ?string $acheteur = null;

    #[ORM\Column(length: 255)]
    private ?string $montantTotal = null;

    #[ORM\Column(length: 255)]
    private ?string $vendeur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdVente(): ?int
    {
        return $this->idVente;
    }

    public function setIdVente(int $idVente): static
    {
        $this->idVente = $idVente;

        return $this;
    }

    public function getDateVente(): ?\DateTime
    {
        return $this->dateVente;
    }

    public function setDateVente(\DateTime $dateVente): static
    {
        $this->dateVente = $dateVente;

        return $this;
    }

    public function getAcheteur(): ?string
    {
        return $this->acheteur;
    }

    public function setAcheteur(string $acheteur): static
    {
        $this->acheteur = $acheteur;

        return $this;
    }

    public function getMontantTotal(): ?string
    {
        return $this->montantTotal;
    }

    public function setMontantTotal(string $montantTotal): static
    {
        $this->montantTotal = $montantTotal;

        return $this;
    }

    public function getVendeur(): ?string
    {
        return $this->vendeur;
    }

    public function setVendeur(string $vendeur): static
    {
        $this->vendeur = $vendeur;

        return $this;
    }
}
