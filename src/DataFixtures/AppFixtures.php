<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use App\Entity\Projet;
use App\Entity\Developpeur;
use App\Entity\Technologie;
use App\Entity\Hebergement;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Créer un utilisateur admin
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $admin->setNom('Admin');
        $admin->setPrenom('Super');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setStatut('ACTIF');
        $admin->setCreated(new \DateTime());
        $admin->setUpdated(new \DateTime());
        $manager->persist($admin);

        // Créer un projet de test
        $projet = new Projet();
        $projet->setNom('Projet Test');
        $projet->setDescription('Description du projet test');
        $projet->setStatus('en cours');
        $projet->setCreated(new \DateTime());
        $projet->setUpdated(new \DateTime());
        $manager->persist($projet);

        // Créer un développeur de test
        $dev = new Developpeur();
        $dev->setNom('Développeur');
        $dev->setPrenom('Test');
        $dev->setEmail('dev@example.com');
        $dev->setTelephone('0123456789');
        $dev->setUser($admin);
        $dev->setCreated(new \DateTime());
        $dev->setUpdated(new \DateTime());
        $manager->persist($dev);

        // Créer une technologie de test
        $tech = new Technologie();
        $tech->setNom('Symfony');
        $tech->setVersion('7.2');
        $tech->setCreated(new \DateTime());
        $tech->setUpdated(new \DateTime());
        $manager->persist($tech);

        // Créer un hébergement de test
        $hebergement = new Hebergement();
        $hebergement->setFournisseur('Hébergement Test');
        $hebergement->setType('VPS');
        $hebergement->setUrl('https://example.com');
        $hebergement->setDateExpiration(new \DateTime('+1 year'));
        $hebergement->setCreated(new \DateTime());
        $hebergement->setUpdated(new \DateTime());
        $manager->persist($hebergement);

        $manager->flush();
    }
}
