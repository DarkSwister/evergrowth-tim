<?php


namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        $existingAdmin = $manager->getRepository(User::class)->findOneBy(['email' => 'admin@example.com']);

        if (!$existingAdmin) {
            $admin = new User();
            $admin->setEmail('admin@example.com');
            $admin->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
            $admin->setPassword(
                $this->passwordHasher->hashPassword($admin, 'password')
            );
            $manager->persist($admin);
        }

        // Check if regular user already exists
        $existingUser = $manager->getRepository(User::class)->findOneBy(['email' => 'user@example.com']);

        if (!$existingUser) {
            $user = new User();
            $user->setEmail('user@example.com');
            $user->setRoles(['ROLE_USER']);
            $user->setPassword(
                $this->passwordHasher->hashPassword($user, 'password')
            );
            $manager->persist($user);
        }

        $manager->flush();
    }
}
