<?php

namespace App\DataFixtures;

use App\Entity\TypeDechet;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Créer des types de déchets
        $typesDechets = [
            ['Plastique', 'Bouteilles et emballages plastiques'],
            ['Verre', 'Bouteilles et pots en verre'],
            ['Métal', 'Canettes et emballages métalliques'],
            ['Papier', 'Journaux et magazines'],
            ['Carton', 'Emballages en carton']
        ];

        foreach ($typesDechets as $typeData) {
            $type = new TypeDechet();
            $type->setNomType($typeData[0]);
            $type->setDescription($typeData[1]);
            $manager->persist($type);
        }

        // Créer un utilisateur test
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setRoles(['ROLE_USER']);
        $user->setPassword('password');
        $user->setNom('Utilisateur Test');
        $user->setTelephone('0123456789');
        $user->setAdresse('123 Rue Test, Tunis');
        $user->setStatut('actif');
        $manager->persist($user);

        $manager->flush();
    }
}