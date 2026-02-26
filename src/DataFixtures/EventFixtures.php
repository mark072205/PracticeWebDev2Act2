<?php

namespace App\DataFixtures;

use App\Entity\Event;
use App\Entity\Venue;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class EventFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $event1 = new Event();
        $event1->setTitle('Adasdasdsa');
        $event1->setDescription('adsdada');
        $event1->setStartDate(new \DateTimeImmutable('2025-03-15 09:00:00'));
        $event1->setEndDate(new \DateTimeImmutable('2025-03-17 18:00:00'));
        $event1->setPrice(299.99);
        $event1->setMaxAttendees(2000);
        $event1->setStatus('published');
        $manager->persist($event1);


        $manager->flush();
    }
}
