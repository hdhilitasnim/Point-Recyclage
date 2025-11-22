<?php

namespace App\Entity;

use App\Repository\AdminRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdminRepository::class)]
class Admin extends User
{
   #[ORM\OneToMany(mappedBy: "admin", targetEntity: Contrat::class)]
    private $contratsGerés;

    #[ORM\OneToMany(mappedBy: "admin", targetEntity: User::class)]
    private $usersAdministrés;
}
