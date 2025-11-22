<?php

namespace App\Entity;

use App\Repository\DechetRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DechetRepository::class)]
class Dechet
{
#[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $designation = null;

    #[ORM\Column(type: "float")]
    private ?float $poids = null;

    #[ORM\Column(type: "datetime")]
    private ?\DateTime $dateDepot = null;

public function getId(): ?int
{
    return $this->id;
}

public function setIdDechet(?int $id): static
{
    $this->id = $id;
    return $this;
}

public function getDesignation(): ?string
{
    return $this->designation;
}

public function setDesignation(string $designation): static
{
    $this->designation = $designation;
    return $this;
}

public function getPoids(): ?float
{
    return $this->poids;
}

public function setPoids(float $poids): static
{
    $this->poids = $poids;
    return $this;
}

public function getDateDepot(): ?\DateTime
{
    return $this->dateDepot;
}

public function setDateDepot(\DateTime $dateDepot): static
{
    $this->dateDepot = $dateDepot;
    return $this;
}


    #[ORM\ManyToOne(targetEntity: TypeDechet::class, inversedBy: "dechets")]
    private ?TypeDechet $typeDechet = null;

    #[ORM\ManyToOne(targetEntity: PointRecyclage::class, inversedBy: "dechetsStockes")]
    private ?PointRecyclage $pointRecyclage = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    private ?User $userDepot = null;

    #[ORM\ManyToOne(targetEntity: TransporteurDechet::class, inversedBy: "dechetsTransportes" )]
    private ?TransporteurDechet $transporteur = null;
    #[ORM\OneToOne(mappedBy: 'dechet', targetEntity: DechetVendu::class)]
    private ?DechetVendu $dechetVendu = null;
}