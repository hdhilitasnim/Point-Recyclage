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
    private ?int $id= null;

    #[ORM\Column(type: "datetime")]
    private ?\DateTime $dateVente = null;

    #[ORM\Column(length: 255)]
    private ?string $acheteur = null;

    #[ORM\Column(type: "float")]
    private ?float $montantTotal = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;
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

    public function getMontantTotal(): ?float
    {
        return $this->montantTotal;
    }

    public function setMontantTotal(float $montantTotal): static
    {
        $this->montantTotal = $montantTotal;
        return $this;
    }

    public function getVendeur(): ?User
    {
        return $this->vendeur;
    }

    public function setVendeur(?User $vendeur): static
    {
        $this->vendeur = $vendeur;
        return $this;
    }
    
    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: "ventesVendeur")]
    private ?User $vendeur = null;
    
#[ORM\ManyToOne(targetEntity: User::class, inversedBy: "ventesAcheteur")]
private ?User $acheteurr = null;

    #[ORM\OneToMany(mappedBy: "vente", targetEntity: DechetVendu::class)]
    private $dechetsVendus;
}
