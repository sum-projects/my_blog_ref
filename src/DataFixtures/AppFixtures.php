<?php declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Post;
use App\Enum\PostStatus;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as Faker;
use Symfony\Component\Uid\Uuid;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker::create();

        


        for ($i = 0; $i < 50; $i++) {
            $date = $faker->dateTimeBetween('-1 years');

            $post = new Post(
                Uuid::v4(),
                $faker->text(100),
                $faker->text(5000),
                $i % 15 === 0 ? PostStatus::Archived : PostStatus::Published,
                DateTimeImmutable::createFromMutable($date),
                DateTimeImmutable::createFromMutable($date),
            );

            $manager->persist($post);
        }

        $manager->flush();
    }
}
