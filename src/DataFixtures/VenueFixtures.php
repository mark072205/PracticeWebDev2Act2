<?php

namespace App\DataFixtures;

use App\Entity\Venue;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class VenueFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $venue1 = new Venue();
        $venue1->setName('Grand');
        $venue1->setAddress('dsdsda');
        $venue1->setCapacity(5000);
        $manager->persist($venue1);

        $manager->flush();
    }
}
