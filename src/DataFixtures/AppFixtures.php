<?php declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Comment;
use App\Entity\CommentVote;
use App\Entity\Post;
use App\Entity\PostStar;
use App\Entity\User;
use App\Enum\CommentStatus;
use App\Enum\CommentVote as CommentVoteEnum;
use App\Enum\PostStatus;
use App\Enum\RoleUser;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as Faker;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Uid\Uuid;

class AppFixtures extends Fixture
{

    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    )
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Faker::create();

        $authors = [];
        $users = [];
        for ($i = 0; $i < 20; $i++) {
            if ($i === 2) {
                $user = User::newAdmin('admin@blog.com', $faker->UserName());
            } elseif ($i % 5 === 0) {
                $user = User::newAuthor($faker->email(), $faker->UserName());
                $authors[] = $user;
            } else {
                $user = User::newUser($faker->email(), $faker->UserName());
            }
            $users[] = $user;

            $user->setPassword($this->passwordHasher->hashPassword($user, 'qwe'));
            $manager->persist($user);

        }

        $posts = [];
        for ($i = 0; $i < 50; $i++) {
            $date = $faker->dateTimeBetween('-1 years');

            $post = new Post(
                Uuid::v4(),
                $faker->text(100),
                $faker->text(5000),
                $i % 15 === 0 ? PostStatus::Archived : PostStatus::Published,
                $authors[array_rand($authors)],
                new ArrayCollection(),
                new ArrayCollection(),
                DateTimeImmutable::createFromMutable($date),
                DateTimeImmutable::createFromMutable($date),
            );
            $posts[]= $post;

            $manager->persist($post);

        }

        $comments = [];
        /**
         * @var Post $post
         */
        foreach ($posts as $post) {
            if ($post->status()->isArchived()) {
                continue;
            }
            for ($i = 0; $i < random_int(0, 60); $i++) {
                $comment = new Comment(
                    Uuid::v4(),
                    $faker->text(1000),
                    new ArrayCollection(),
                    $i % 15 === 0 ? CommentStatus::Archived : CommentStatus::Published,
                    $authors[array_rand($authors)],
                    $post,
                    new DateTimeImmutable(),
                    new DateTimeImmutable(),
                );
                $comments[] = $comment;
                $post->setComment($comment);
                $manager->persist($comment);
            }

            $usersForRating = $users;
            shuffle($usersForRating);

            $ratingsCount = random_int(0, count($usersForRating));

            for ($i = 0; $i < $ratingsCount; $i++) {
                $star = new PostStar(
                    Uuid::v4(),
                    $faker->randomElement(range(1.0, 5.0, 0.5)),
                    $post,
                    $usersForRating[$i],
                    new DateTimeImmutable(),
                    new DateTimeImmutable(),
                );

                $manager->persist($star);
            }

        }

        /**
         * @var Comment $comment
         */
        foreach ($comments as $comment) {
            $usersForVoting = $users;
            shuffle($usersForVoting);

            $votingCount = random_int(0, count($usersForVoting));

            for ($i = 0; $i < $votingCount; $i++) {
                $j = random_int(0, 100);

                if ($j <= 50) {
                    $vote = CommentVoteEnum::NONE;
                } elseif ($j <= 85) {
                    $vote = CommentVoteEnum::LIKE;
                } else {
                    $vote = CommentVoteEnum::UNLIKE;
                }

                $commentVote = new CommentVote(
                    Uuid::v4(),
                    $vote,
                    $usersForVoting[$i],
                    $comment,
                    new DateTimeImmutable(),
                    new DateTimeImmutable(),
                );

                $manager->persist($commentVote);
            }
        }

        $manager->flush();
    }
}
