<?php

declare(strict_types=1);

namespace App\Account\DataFixture;

use App\Account\Entity\Account;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AccountFixture extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $password_hasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $demo = new Account();
        $demo->setUsername('demo');

        $password = $this->password_hasher->hashPassword($demo, 'demo');
        $demo->setPassword($password);

        $manager->persist($demo);
        $manager->flush();
    }
}
