<?php

namespace App\Entity;

use App\Repository\DechetVenduRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DechetVenduRepository::class)]
class DechetVendu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $idDechetVendu = null;

    #[ORM\Column]
    private ?float $quantite = null;

    #[ORM\Column]
    private ?float $prixUnitaire = null;

    #[ORM\Column]
    private ?float $sousTotale = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdDechetVendu(): ?int
    {
        return $this->idDechetVendu;
    }

    public function setIdDechetVendu(int $idDechetVendu): static
    {
        $this->idDechetVendu = $idDechetVendu;

        return $this;
    }

    public function getQuantite(): ?float
    {
        return $this->quantite;
    }

    public function setQuantite(float $quantite): static
    {
        $this->quantite = $quantite;

        return $this;
    }

    public function getPrixUnitaire(): ?float
    {
        return $this->prixUnitaire;
    }

    public function setPrixUnitaire(float $prixUnitaire): static
    {
        $this->prixUnitaire = $prixUnitaire;

        return $this;
    }

    public function getSousTotale(): ?float
    {
        return $this->sousTotale;
    }

    public function setSousTotale(float $sousTotale): static
    {
        $this->sousTotale = $sousTotale;

        return $this;
    }
}
