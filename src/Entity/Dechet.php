<?php

namespace App\Entity;

use App\Repository\DechetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DechetRepository::class)]
class Dechet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: TypeDechet::class, inversedBy: 'dechets')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: "Le type de déchet est obligatoire")]
    private ?TypeDechet $typeDechet = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(max: 500, maxMessage: "La description ne peut pas dépasser {{ limit }} caractères")]
    private ?string $description = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\NotBlank(message: "La quantité est obligatoire")]
    #[Assert\Positive(message: "La quantité doit être positive")]
    private ?string $quantite = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\NotBlank(message: "Le prix unitaire est obligatoire")]
    #[Assert\Positive(message: "Le prix doit être positif")]
    private ?string $prixUnitaire = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(
        choices: ['disponible', 'vendu', 'reserve', 'retire'],
        message: "Statut invalide"
    )]
    private ?string $etat = 'disponible';

    #[ORM\Column(type: 'datetime')]
    #[Assert\NotNull(message: "La date de dépôt est obligatoire")]
    private ?\DateTimeInterface $dateDepot = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'dechets')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: "Le propriétaire est obligatoire")]
    private ?User $proprietaire = null;

    #[ORM\ManyToOne(targetEntity: PointRecyclage::class, inversedBy: 'dechets')]
    private ?PointRecyclage $pointRecyclage = null;

    #[ORM\OneToMany(mappedBy: 'dechet', targetEntity: DechetVendu::class)]
    private Collection $dechetsVendus;

    public function __construct()
    {
        $this->dechetsVendus = new ArrayCollection();
        $this->dateDepot = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypeDechet(): ?TypeDechet
    {
        return $this->typeDechet;
    }

    public function setTypeDechet(?TypeDechet $typeDechet): static
    {
        $this->typeDechet = $typeDechet;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getQuantite(): ?string
    {
        return $this->quantite;
    }

    public function setQuantite(string $quantite): static
    {
        $this->quantite = $quantite;
        return $this;
    }

    public function getPrixUnitaire(): ?string
    {
        return $this->prixUnitaire;
    }

    public function setPrixUnitaire(string $prixUnitaire): static
    {
        $this->prixUnitaire = $prixUnitaire;
        return $this;
    }

    public function getEtat(): ?string
    {
        return $this->etat;
    }

    public function setEtat(string $etat): static
    {
        $this->etat = $etat;
        return $this;
    }

    public function getDateDepot(): ?\DateTimeInterface
    {
        return $this->dateDepot;
    }

    public function setDateDepot(\DateTimeInterface $dateDepot): static
    {
        $this->dateDepot = $dateDepot;
        return $this;
    }

    public function getProprietaire(): ?User
    {
        return $this->proprietaire;
    }

    public function setProprietaire(?User $proprietaire): static
    {
        $this->proprietaire = $proprietaire;
        return $this;
    }

    public function getPointRecyclage(): ?PointRecyclage
    {
        return $this->pointRecyclage;
    }

    public function setPointRecyclage(?PointRecyclage $pointRecyclage): static
    {
        $this->pointRecyclage = $pointRecyclage;
        return $this;
    }

    /**
     * @return Collection<int, DechetVendu>
     */
    public function getDechetsVendus(): Collection
    {
        return $this->dechetsVendus;
    }

    public function addDechetVendu(DechetVendu $dechetVendu): static
    {
        if (!$this->dechetsVendus->contains($dechetVendu)) {
            $this->dechetsVendus->add($dechetVendu);
            $dechetVendu->setDechet($this);
        }

        return $this;
    }

    public function removeDechetVendu(DechetVendu $dechetVendu): static
    {
        if ($this->dechetsVendus->removeElement($dechetVendu)) {
            if ($dechetVendu->getDechet() === $this) {
                $dechetVendu->setDechet(null);
            }
        }

        return $this;
    }
}