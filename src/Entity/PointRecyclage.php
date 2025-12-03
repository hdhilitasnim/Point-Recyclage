<?php

namespace App\Entity;

use App\Repository\PointRecyclageRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: PointRecyclageRepository::class)]
#[ORM\HasLifecycleCallbacks]
class PointRecyclage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank(message: "Le nom du point est obligatoire")]
    #[Assert\Length(
        min: 3,
        max: 225,
        minMessage: "Le nom doit faire au moins {{ limit }} caractères",
        maxMessage: "Le nom ne peut pas dépasser {{ limit }} caractères"
    )]
    #[ORM\Column(length: 225)]
    private ?string $nomPoint = null;

    #[Assert\NotBlank(message: "L'adresse est obligatoire")]
    #[Assert\Length(min: 10, max: 255, minMessage: "L'adresse doit être plus détaillée")]
    #[Assert\Regex(
        pattern: '/@/',
        match: false,
        message: "❌ ERREUR : L'adresse ne doit pas contenir d'email. Utilisez une adresse physique."
    )]
    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[Assert\NotBlank(message: "La capacité maximale est obligatoire")]
    #[Assert\Positive(message: "La capacité maximale doit être positive")]
    #[ORM\Column]
    private ?float $capaciteMax = null;

    #[Assert\PositiveOrZero(message: "La capacité actuelle doit être positive ou zéro")]
    #[Assert\LessThanOrEqual(
        propertyPath: "capaciteMax",
        message: "La capacité actuelle ({{ value }} kg) ne peut pas dépasser la capacité maximale ({{ compared_value }} kg)"
    )]
    #[ORM\Column]
    private ?float $capaciteActuelle = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null; // Calculé automatiquement

    #[ORM\OneToMany(mappedBy: 'pointRecyclage', targetEntity: Dechet::class, cascade: ['persist', 'remove'])]
    private Collection $dechets;

    #[ORM\OneToOne(targetEntity: ResponsablePoint::class, inversedBy: 'pointRecyclage')]
    private ?ResponsablePoint $responsable = null;

    #[ORM\ManyToOne(targetEntity: TransporteurDechet::class, inversedBy: "pointsDesservis")]
    private ?TransporteurDechet $transporteur = null;

    public function __construct()
    {
        $this->dechets = new ArrayCollection();
        $this->capaciteActuelle = 0; // Valeur par défaut
        $this->statut = 'inactif'; // Par défaut car capacité actuelle = 0
    }

    /**
     * @Assert\Callback
     */
    public function validateCapacites(ExecutionContextInterface $context): void
    {
        // Validation 1: capacité actuelle ≤ capacité maximale
        if ($this->capaciteActuelle > $this->capaciteMax) {
            $context->buildViolation('❌ La capacité actuelle ne peut pas dépasser la capacité maximale')
                ->atPath('capaciteActuelle')
                ->addViolation();
        }
        
        // Validation 2: taux de remplissage ≤ 100%
        if ($this->capaciteMax > 0 && ($this->capaciteActuelle / $this->capaciteMax) > 1) {
            $context->buildViolation('⚠️ Le taux de remplissage ne peut pas dépasser 100%')
                ->atPath('capaciteActuelle')
                ->addViolation();
        }
        
        // Validation 3: capacité max doit être > 0
        if ($this->capaciteMax <= 0) {
            $context->buildViolation('La capacité maximale doit être supérieure à 0')
                ->atPath('capaciteMax')
                ->addViolation();
        }
    }

    /**
     * Calcule et définit automatiquement le statut basé sur le taux de remplissage
     */
    public function calculerStatutAutomatique(): void
    {
        if ($this->capaciteMax <= 0) {
            $this->statut = 'inactif';
            return;
        }

        $taux = ($this->capaciteActuelle / $this->capaciteMax) * 100;

        if ($taux >= 90) {
            $this->statut = 'sature';
        } elseif ($taux >= 80) {
            $this->statut = 'maintenance';
        } elseif ($this->capaciteActuelle > 0) {
            $this->statut = 'actif';
        } else {
            $this->statut = 'inactif';
        }
    }

    /**
     * @ORM\PrePersist
     * @ORM\PreUpdate
     */
    public function updateStatut(): void
    {
        $this->calculerStatutAutomatique();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;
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
        $this->calculerStatutAutomatique();
        return $this;
    }

    public function getCapaciteActuelle(): ?float
    {
        return $this->capaciteActuelle;
    }

    public function setCapaciteActuelle(float $capaciteActuelle): static
    {
        $this->capaciteActuelle = $capaciteActuelle;
        $this->calculerStatutAutomatique();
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

    /**
     * @return Collection<int, Dechet>
     */
    public function getDechets(): Collection
    {
        return $this->dechets;
    }

    public function addDechet(Dechet $dechet): static
    {
        if (!$this->dechets->contains($dechet)) {
            $this->dechets->add($dechet);
            $dechet->setPointRecyclage($this);
        }
        return $this;
    }

    public function removeDechet(Dechet $dechet): static
    {
        if ($this->dechets->removeElement($dechet)) {
            if ($dechet->getPointRecyclage() === $this) {
                $dechet->setPointRecyclage(null);
            }
        }
        return $this;
    }

    public function getResponsable(): ?ResponsablePoint
    {
        return $this->responsable;
    }

    public function setResponsable(?ResponsablePoint $responsable): static
    {
        $this->responsable = $responsable;
        return $this;
    }

    public function getTransporteur(): ?TransporteurDechet
    {
        return $this->transporteur;
    }

    public function setTransporteur(?TransporteurDechet $transporteur): static
    {
        $this->transporteur = $transporteur;
        return $this;
    }

    /**
     * Retourne le taux de remplissage en pourcentage
     */
    public function getTauxRemplissage(): float
    {
        if ($this->capaciteMax <= 0) {
            return 0;
        }
        return min(100, ($this->capaciteActuelle / $this->capaciteMax) * 100);
    }

    /**
     * Retourne la capacité restante
     */
    public function getCapaciteRestante(): float
    {
        return max(0, $this->capaciteMax - $this->capaciteActuelle);
    }
    
    /**
     * Vérifie si le point est valide (pas de dépassement)
     */
    public function estValide(): bool
    {
        return $this->capaciteMax > 0 && $this->capaciteActuelle <= $this->capaciteMax;
    }
}