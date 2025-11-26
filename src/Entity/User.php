<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: '`user`')]
#[ORM\InheritanceType("SINGLE_TABLE")]
#[ORM\DiscriminatorColumn(name: "type_user", type: "string")]
#[ORM\DiscriminatorMap([
    "user" => User::class,
    "admin" => Admin::class,
    "entreprise" => Entreprise::class,
    "citoyen" => Citoyen::class,
    "transporteur" => TransporteurDechet::class
])]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $motDePasse = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column]
    private ?int $telephone = null;


     public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getMotDePasse(): ?string
    {
        return $this->motDePasse;
    }

    public function setMotDePasse(string $motDePasse): self
    {
        $this->motDePasse = $motDePasse;
        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): self
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getTelephone(): ?int
    {
        return $this->telephone;
    }

    public function setTelephone(int $telephone): self
    {
        $this->telephone = $telephone;
        return $this;
    }

    #[ORM\ManyToOne(targetEntity: Admin::class, inversedBy: "users")]
    private ?Admin $admin = null;

    
    #[ORM\OneToMany(mappedBy: 'userConcerner', targetEntity: Contrat::class)]
    private Collection $contratsConcerner;

   
    #[ORM\OneToMany(mappedBy: "vendeur", targetEntity: Vente::class)]
    private $ventesVendeur;

    #[ORM\OneToMany(mappedBy: "acheteur", targetEntity: Vente::class)]
    private $ventesAcheteur;

    #[ORM\OneToMany(mappedBy: "userDepot", targetEntity: Dechet::class)]
    private $dechetsDepot;
}
