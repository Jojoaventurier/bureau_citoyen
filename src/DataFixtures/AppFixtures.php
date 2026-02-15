<?php

namespace App\DataFixtures;

use App\Entity\Actor;
use App\Entity\PoliticalParty;
use App\Entity\Mandate;
use App\Entity\Scrutin;
use App\Entity\GroupVote;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 1. Créer un Parti
        $party = new PoliticalParty();
        $party->setName('Renaissance')
            ->setAcronym('RE')
            ->setColorCode('#0000FF')
            ->setOrientation('CENTRE')
            ->setPositionIndex(5);
        $manager->persist($party);

        // 2. Créer un Acteur
        $actor = new Actor();
        $actor->setFirstName('Jean')
            ->setLastName('Citoyen')
            ->setSlug('jean-citoyen')
            ->setPhoto('https://ui-avatars.com/api/?name=Jean+Citoyen')
            ->setBirthDate(new \DateTimeImmutable('1980-01-01'));
        $manager->persist($actor);

        // 3. Lui donner un Mandat
        $mandate = new Mandate();
        $mandate->setType('DEPUTE_FR')
            ->setStartDate(new \DateTimeImmutable('2022-06-19'))
            ->setIsCurrent(true)
            ->setActor($actor)
            ->setPoliticalParty($party);
        $manager->persist($mandate);

        // 4. Créer un Scrutin (Loi)
        $scrutin = new Scrutin();
        $scrutin->setTitle('Loi Protection Pouvoir d\'Achat')
            ->setOfficialTitle('Projet de loi n°123 portant mesures d\'urgence...')
            ->setNumber(1)
            ->setDate(new \DateTimeImmutable())
            ->setDescription('Une loi visant à limiter l\'inflation sur les produits de base.')
            ->setTotalFor(300)
            ->setTotalAgainst(200)
            ->setTotalAbstain(10)
            ->setResult('ADOPTÉ');
        $manager->persist($scrutin);

        // 5. Ajouter un vote de groupe
        $groupVote = new GroupVote();
        $groupVote->setCountFor(150)
            ->setCountAgainst(0)
            ->setCountAbstain(0)
            ->setScrutin($scrutin)
            ->setPoliticalParty($party);
        $manager->persist($groupVote);

        $manager->flush();
    }
}